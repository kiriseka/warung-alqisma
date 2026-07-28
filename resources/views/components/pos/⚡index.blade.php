<?php

use App\Models\StockHistory;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.app')] #[Title('POS Cashier - Al-Qisma')] class extends Component
{
    public ?int $selectedStoreId = null;

    public string $search = '';

    public array $cart = [];

    public string $paymentMethod = 'cash';

    public float $amountPaid = 0;

    public bool $showSuccessModal = false;

    public ?array $lastTransaction = null;

    public string $activeMobileTab = 'catalog'; // 'catalog' or 'cart'

    public function mount(): void
    {
        $user = Auth::user();

        if ($user->isKasir()) {
            $this->selectedStoreId = $user->store_id;
        } else {
            // Default to first store for super_admin / supervisor
            $firstStore = Store::first();
            $this->selectedStoreId = $firstStore?->id;
        }
    }

    public function updatedSelectedStoreId(): void
    {
        // Clear cart when changing store
        $this->cart = [];
    }

    public function addToCart(int $storeProductId): void
    {
        if (! $this->selectedStoreId) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Pilih cabang toko terlebih dahulu!']);

            return;
        }

        $storeProduct = StoreProduct::with('product')->find($storeProductId);

        if (! $storeProduct) {
            return;
        }

        $currentQtyInCart = $this->cart[$storeProductId]['quantity'] ?? 0;

        if ($currentQtyInCart + 1 > $storeProduct->stock) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Stok produk tidak mencukupi!']);

            return;
        }

        if (isset($this->cart[$storeProductId])) {
            $this->cart[$storeProductId]['quantity'] += 1;
            $this->cart[$storeProductId]['subtotal'] = $this->cart[$storeProductId]['quantity'] * $this->cart[$storeProductId]['price'];
        } else {
            $this->cart[$storeProductId] = [
                'store_product_id' => $storeProduct->id,
                'product_id' => $storeProduct->product_id,
                'name' => $storeProduct->product->name,
                'sku' => $storeProduct->product->sku,
                'unit' => $storeProduct->product->unit,
                'price' => (float) $storeProduct->selling_price,
                'purchase_price' => (float) $storeProduct->purchase_price,
                'quantity' => 1,
                'subtotal' => (float) $storeProduct->selling_price,
                'stock' => $storeProduct->stock,
            ];
        }
    }

    public function updateQuantity(int $storeProductId, int $quantity): void
    {
        if ($quantity <= 0) {
            $this->removeFromCart($storeProductId);

            return;
        }

        $storeProduct = StoreProduct::find($storeProductId);
        if (! $storeProduct) {
            return;
        }

        if ($quantity > $storeProduct->stock) {
            $this->dispatch('notify', ['type' => 'error', 'message' => 'Stok produk hanya tersisa '.$storeProduct->stock]);

            return;
        }

        if (isset($this->cart[$storeProductId])) {
            $this->cart[$storeProductId]['quantity'] = $quantity;
            $this->cart[$storeProductId]['subtotal'] = $quantity * $this->cart[$storeProductId]['price'];
        }
    }

    public function removeFromCart(int $storeProductId): void
    {
        unset($this->cart[$storeProductId]);
    }

    public function clearCart(): void
    {
        $this->cart = [];
    }

    public function getTotalProperty(): float
    {
        return array_sum(array_column($this->cart, 'subtotal'));
    }

    public function checkout(): void
    {
        $user = Auth::user();

        if ($user->isSupervisor() && ! $this->selectedStoreId) {
            $this->addError('store', 'Supervisor harus memilih cabang toko sebelum transaksi.');

            return;
        }

        if (empty($this->cart)) {
            $this->addError('cart', 'Keranjang belanja masih kosong.');

            return;
        }

        $totalAmount = $this->total;

        if ($this->paymentMethod === 'cash' && $this->amountPaid < $totalAmount) {
            $this->addError('amountPaid', 'Jumlah uang pembayaran kurang.');

            return;
        }

        DB::transaction(function () use ($user, $totalAmount) {
            $invoiceNumber = 'INV-'.$this->selectedStoreId.'-'.now()->format('YmdHis').'-'.rand(100, 999);

            $transaction = Transaction::create([
                'store_id' => $this->selectedStoreId,
                'user_id' => $user->id,
                'invoice_number' => $invoiceNumber,
                'total_amount' => $totalAmount,
                'payment_method' => $this->paymentMethod,
            ]);

            $savedDetails = [];

            foreach ($this->cart as $item) {
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['subtotal'],
                ]);

                // Decrement stock in store_products
                $storeProduct = StoreProduct::where('id', $item['store_product_id'])->lockForUpdate()->first();
                if ($storeProduct) {
                    $storeProduct->decrement('stock', $item['quantity']);

                    // Create stock history log
                    StockHistory::create([
                        'store_id' => $this->selectedStoreId,
                        'product_id' => $item['product_id'],
                        'supplier_id' => $storeProduct->supplier_id,
                        'user_id' => $user->id,
                        'type' => 'out',
                        'quantity' => $item['quantity'],
                        'note' => 'Penjualan Kasir ('.$invoiceNumber.')',
                    ]);
                }

                $savedDetails[] = $item;
            }

            $this->lastTransaction = [
                'invoice' => $invoiceNumber,
                'total' => $totalAmount,
                'paid' => $this->paymentMethod === 'cash' ? $this->amountPaid : $totalAmount,
                'change' => $this->paymentMethod === 'cash' ? max(0, $this->amountPaid - $totalAmount) : 0,
                'payment_method' => $this->paymentMethod,
                'items' => $savedDetails,
                'date' => now()->format('d M Y H:i'),
                'store' => Store::find($this->selectedStoreId)?->name,
                'cashier' => $user->name,
            ];

            $this->cart = [];
            $this->amountPaid = 0;
            $this->showSuccessModal = true;
        });
    }

    public function with(): array
    {
        $user = Auth::user();
        $stores = [];

        if ($user->isSuperAdmin() || $user->isSupervisor()) {
            $stores = Store::all();
        }

        $query = StoreProduct::with(['product.category', 'supplier']);

        if ($this->selectedStoreId) {
            // When querying StoreProduct directly, explicitly match store_id
            $query->where('store_products.store_id', $this->selectedStoreId);
        }

        if (! empty($this->search)) {
            $search = $this->search;
            $query->whereHas('product', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                  ->orWhere('sku', 'like', '%'.$search.'%');
            });
        }

        return [
            'stores' => $stores,
            'products' => $query->get(),
        ];
    }
};
?>

<div class="space-y-4">
    <!-- Header Controls & Store Switcher -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-brand-purple-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                </svg>
                Kasir POS Point of Sales
            </h2>
            <p class="text-xs text-slate-500 font-medium mt-0.5">Kelola transaksi checkout cepat per cabang toko</p>
        </div>

        @if(auth()->user()->isSupervisor() || auth()->user()->isSuperAdmin())
            <!-- Mandatory Store Selector for Supervisor / Super Admin -->
            <div class="w-full md:w-auto flex items-center gap-2 bg-slate-50 p-2 rounded-xl border border-slate-200">
                <label for="store_select" class="text-xs font-bold text-slate-600 uppercase tracking-wider shrink-0">Cabang:</label>
                <select id="store_select" wire:model.live="selectedStoreId"
                        class="w-full md:w-56 px-3 py-1.5 rounded-lg border border-slate-300 text-sm font-bold text-slate-800 focus:ring-2 focus:ring-brand-purple">
                    @foreach($stores as $store)
                        <option value="{{ $store->id }}">{{ $store->name }}</option>
                    @endforeach
                </select>
            </div>
        @else
            <div class="px-3.5 py-1.5 rounded-xl bg-brand-purple-light text-brand-purple-dark font-bold text-xs flex items-center gap-2 border border-brand-purple/20">
                <span class="w-2 h-2 rounded-full bg-brand-purple-dark animate-pulse"></span>
                <span>Cabang Aktif: {{ auth()->user()->store?->name }}</span>
            </div>
        @endif
    </div>

    <!-- Mobile View Tabs (Catalog vs Cart) -->
    <div class="md:hidden flex bg-white p-1 rounded-xl border border-slate-200 shadow-sm">
        <button wire:click="$set('activeMobileTab', 'catalog')"
                class="flex-1 py-2 rounded-lg font-bold text-xs transition flex items-center justify-center gap-1.5 {{ $activeMobileTab === 'catalog' ? 'bg-brand-purple text-white shadow-sm' : 'text-slate-600' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
            </svg>
            <span>Katalog Produk</span>
        </button>
        <button wire:click="$set('activeMobileTab', 'cart')"
                class="flex-1 py-2 rounded-lg font-bold text-xs transition flex items-center justify-center gap-1.5 relative {{ $activeMobileTab === 'cart' ? 'bg-brand-purple text-white shadow-sm' : 'text-slate-600' }}">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
            <span>Keranjang Belanja</span>
            @if(count($cart) > 0)
                <span class="ml-1 px-1.5 py-0.2 rounded-full text-[10px] font-black bg-rose-500 text-white">
                    {{ count($cart) }}
                </span>
            @endif
        </button>
    </div>

    <!-- Main Content: Catalog Grid & Cart Drawer -->
    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start">

        <!-- Product Catalog Column (Left side desktop / Mobile Tab 1) -->
        <div class="md:col-span-7 lg:col-span-8 space-y-4 {{ $activeMobileTab === 'catalog' ? 'block' : 'hidden md:block' }}">
            <!-- Search bar -->
            <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-sm">
                <div class="relative">
                    <input wire:model.live.debounce.200ms="search" type="text"
                           placeholder="Cari produk berdasarkan SKU atau Nama..."
                           class="w-full pl-10 pr-4 py-2.5 rounded-xl border border-slate-200 focus:ring-2 focus:ring-brand-purple text-slate-800 text-sm font-medium" />
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Product Grid -->
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-3">
                @forelse($products as $sp)
                    <div class="bg-white rounded-2xl border border-slate-200 p-3.5 flex flex-col justify-between shadow-sm hover:shadow-md transition duration-200 group relative">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-100 text-slate-600 uppercase tracking-wider">
                                    {{ $sp->product->category->name }}
                                </span>
                                <span class="text-[10px] font-mono text-slate-400 font-medium">{{ $sp->product->sku }}</span>
                            </div>
                            <h3 class="font-bold text-slate-800 text-sm line-clamp-2 leading-snug group-hover:text-brand-purple-dark transition">
                                {{ $sp->product->name }}
                            </h3>
                        </div>

                        <div class="mt-3 pt-2 border-t border-slate-100 flex flex-col gap-2">
                            <div class="flex items-baseline justify-between">
                                <span class="font-extrabold text-sm text-slate-900">
                                    Rp {{ number_format($sp->selling_price, 0, ',', '.') }}
                                </span>
                                <span class="text-[11px] font-semibold {{ $sp->stock <= $sp->min_stock ? 'text-rose-600 font-bold' : 'text-slate-500' }}">
                                    Stok: {{ $sp->stock }} {{ $sp->product->unit }}
                                </span>
                            </div>

                            <button wire:click="addToCart({{ $sp->id }})"
                                    @disabled($sp->stock <= 0)
                                    class="w-full py-2 px-3 rounded-xl font-bold text-xs flex items-center justify-center gap-1.5 transition active:scale-95 shadow-sm {{ $sp->stock > 0 ? 'bg-brand-purple hover:bg-brand-purple-dark text-white shadow-brand-purple/20' : 'bg-slate-200 text-slate-400 cursor-not-allowed' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                                </svg>
                                <span>Tambah</span>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-slate-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-12 w-12 text-slate-300 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                        <p class="text-sm font-semibold text-slate-600">Tidak ada produk ditemukan di cabang ini.</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Cart & Checkout Panel (Right side desktop / Mobile Tab 2) -->
        <div class="md:col-span-5 lg:col-span-4 bg-white rounded-2xl border border-slate-200 shadow-sm p-4 sticky top-4 space-y-4 {{ $activeMobileTab === 'cart' ? 'block' : 'hidden md:block' }}">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="flex items-center gap-2">
                    <div class="w-7 h-7 rounded-lg bg-brand-purple-light text-brand-purple-dark flex items-center justify-center font-bold text-xs">
                        {{ count($cart) }}
                    </div>
                    <h3 class="font-extrabold text-slate-800 text-base">Keranjang Belanja</h3>
                </div>

                @if(count($cart) > 0)
                    <button wire:click="clearCart" class="text-xs font-bold text-rose-600 hover:text-rose-700">
                        Kosongkan
                    </button>
                @endif
            </div>

            <!-- Cart Items List -->
            <div class="space-y-3 max-h-72 overflow-y-auto pr-1">
                @forelse($cart as $id => $item)
                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200/60 flex items-center justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <h4 class="font-bold text-slate-800 text-xs truncate">{{ $item['name'] }}</h4>
                            <div class="text-[11px] text-slate-500 font-medium">
                                Rp {{ number_format($item['price'], 0, ',', '.') }} / {{ $item['unit'] }}
                            </div>
                            <div class="text-xs font-extrabold text-brand-purple-dark mt-0.5">
                                Subtotal: Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Quantity Counter Buttons -->
                        <div class="flex items-center gap-1.5 shrink-0 bg-white border border-slate-300 rounded-lg p-0.5">
                            <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] - 1 }})"
                                    class="w-6 h-6 rounded bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 flex items-center justify-center text-xs">
                                -
                            </button>
                            <span class="w-6 text-center font-bold text-xs text-slate-800">{{ $item['quantity'] }}</span>
                            <button wire:click="updateQuantity({{ $id }}, {{ $item['quantity'] + 1 }})"
                                    class="w-6 h-6 rounded bg-slate-100 text-slate-700 font-bold hover:bg-slate-200 flex items-center justify-center text-xs">
                                +
                            </button>
                        </div>

                        <button wire:click="removeFromCart({{ $id }})" class="text-slate-400 hover:text-rose-600 p-1">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                        </button>
                    </div>
                @empty
                    <div class="py-8 text-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-8 w-8 mb-1 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        <p class="text-xs font-semibold">Keranjang masih kosong.</p>
                    </div>
                @endforelse
            </div>

            <!-- Checkout Form & Payment Summary -->
            <div class="border-t border-slate-100 pt-4 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="font-bold text-slate-600">Total Pembayaran:</span>
                    <span class="font-black text-xl text-slate-900">
                        Rp {{ number_format($this->total, 0, ',', '.') }}
                    </span>
                </div>

                @if(count($cart) > 0)
                    <!-- Payment Method selector -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Metode Pembayaran</label>
                        <div class="grid grid-cols-3 gap-2">
                            @foreach(['cash' => 'Tunai', 'qris' => 'QRIS', 'debit' => 'Debit'] as $key => $label)
                                <button wire:click="$set('paymentMethod', '{{ $key }}')"
                                        class="py-2 rounded-xl text-xs font-bold border transition text-center {{ $paymentMethod === $key ? 'bg-brand-purple text-white border-brand-purple shadow-sm' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50' }}">
                                    {{ $label }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    @if($paymentMethod === 'cash')
                        <div>
                            <label for="amountPaid" class="block text-xs font-bold text-slate-700 mb-1">Jumlah Uang Diterima (Rp)</label>
                            <input wire:model.live="amountPaid" id="amountPaid" type="number" step="500"
                                   class="w-full px-3 py-2 rounded-xl border border-slate-300 font-extrabold text-slate-900 focus:ring-2 focus:ring-brand-purple text-base"
                                   placeholder="0" />
                            @error('amountPaid')
                                <p class="mt-1 text-xs text-rose-600 font-bold">{{ $message }}</p>
                            @enderror

                            @if($amountPaid >= $this->total && $this->total > 0)
                                <div class="mt-2 text-xs font-extrabold text-brand-green-dark bg-brand-green-light/50 p-2 rounded-lg border border-brand-green/30 flex justify-between">
                                    <span>Kembalian:</span>
                                    <span>Rp {{ number_format($amountPaid - $this->total, 0, ',', '.') }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    @error('cart')
                        <p class="text-xs text-rose-600 font-bold">{{ $message }}</p>
                    @enderror

                    <!-- Large Thumb-Friendly Checkout Button -->
                    <button wire:click="checkout"
                            class="w-full py-3.5 px-4 rounded-xl bg-brand-green-dark hover:bg-brand-green text-slate-900 font-black text-base shadow-lg shadow-brand-green/30 hover:shadow-brand-green/50 active:scale-[0.98] transition duration-200 flex items-center justify-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <span>Selesaikan Transaksi</span>
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Success Receipt Modal -->
    @if($showSuccessModal && $lastTransaction)
        <div class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-sm w-full p-6 space-y-4 shadow-2xl border border-slate-100">
                <div class="text-center space-y-1">
                    <div class="w-12 h-12 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center mx-auto mb-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-black text-slate-900">Transaksi Berhasil!</h3>
                    <p class="text-xs text-slate-500 font-mono">{{ $lastTransaction['invoice'] }}</p>
                </div>

                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-200 text-xs space-y-2 font-mono">
                    <div class="flex justify-between text-slate-600">
                        <span>Cabang:</span>
                        <span class="font-bold text-slate-800">{{ $lastTransaction['store'] }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Kasir:</span>
                        <span class="font-bold text-slate-800">{{ $lastTransaction['cashier'] }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Waktu:</span>
                        <span class="text-slate-800">{{ $lastTransaction['date'] }}</span>
                    </div>
                    <div class="border-t border-dashed border-slate-300 pt-2 space-y-1">
                        @foreach($lastTransaction['items'] as $it)
                            <div class="flex justify-between">
                                <span>{{ $it['name'] }} (x{{ $it['quantity'] }})</span>
                                <span>Rp {{ number_format($it['subtotal'], 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="border-t border-slate-300 pt-2 font-bold flex justify-between text-sm text-slate-900">
                        <span>Total:</span>
                        <span>Rp {{ number_format($lastTransaction['total'], 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-slate-600">
                        <span>Metode:</span>
                        <span class="uppercase font-bold">{{ $lastTransaction['payment_method'] }}</span>
                    </div>
                    @if($lastTransaction['payment_method'] === 'cash')
                        <div class="flex justify-between text-slate-600">
                            <span>Bayar:</span>
                            <span>Rp {{ number_format($lastTransaction['paid'], 0, ',', '.') }}</span>
                        </div>
                        <div class="flex justify-between text-emerald-700 font-bold">
                            <span>Kembalian:</span>
                            <span>Rp {{ number_format($lastTransaction['change'], 0, ',', '.') }}</span>
                        </div>
                    @endif
                </div>

                <button wire:click="$set('showSuccessModal', false)"
                        class="w-full py-3 rounded-xl bg-slate-900 text-white font-bold text-sm shadow-md hover:bg-slate-800 transition">
                    Tutup & Transaksi Baru
                </button>
            </div>
        </div>
    @endif
</div>
