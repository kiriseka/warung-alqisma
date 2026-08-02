<?php

use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('components.layouts.app')] #[Title('Stok Cabang - Al-Qisma')] class extends Component
{
    public ?int $selectedStoreId = null;

    public string $search = '';

    public bool $showMapModal = false;

    public bool $showRestockModal = false;

    // Form inputs for Mapping product to store
    public ?int $product_id = null;

    public ?int $supplier_id = null;

    public float $purchase_price = 0;

    public float $selling_price = 0;

    public int $stock = 0;

    public int $min_stock = 5;

    // Form inputs for Restock
    public ?int $restockStoreProductId = null;

    public int $restockQuantity = 0;

    public string $restockNote = '';

    public function mount(): void
    {
        $user = Auth::user();
        if ($user->isKasir()) {
            $this->selectedStoreId = $user->store_id;
        } else {
            $firstStore = Store::first();
            $this->selectedStoreId = $firstStore?->id;
        }
    }

    public function openMapModal(): void
    {
        $this->reset(['product_id', 'supplier_id', 'purchase_price', 'selling_price', 'stock', 'min_stock']);
        $this->min_stock = 5;
        $this->showMapModal = true;
    }

    public function openRestockModal(int $storeProductId): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403);
        }

        $this->restockStoreProductId = $storeProductId;
        $this->restockQuantity = 10;
        $this->restockNote = 'Restock Pasokan Supplier';
        $this->showRestockModal = true;
    }

    public function saveStoreProduct(): void
    {
        $this->validate([
            'selectedStoreId' => 'required|exists:stores,id',
            'product_id' => 'required|exists:products,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'purchase_price' => 'required|numeric|min:0',
            'selling_price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'min_stock' => 'required|integer|min:0',
        ]);

        StoreProduct::updateOrCreate(
            [
                'store_id' => $this->selectedStoreId,
                'product_id' => $this->product_id,
            ],
            [
                'supplier_id' => $this->supplier_id,
                'purchase_price' => $this->purchase_price,
                'selling_price' => $this->selling_price,
                'stock' => $this->stock,
                'min_stock' => $this->min_stock,
            ]
        );

        $this->showMapModal = false;
        session()->flash('success', 'Stok & harga produk berhasil diperbarui.');
    }

    public function processRestock(): void
    {
        if (! Auth::user()?->isSuperAdmin()) {
            abort(403);
        }

        $this->validate([
            'restockQuantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () {
            $sp = StoreProduct::findOrFail($this->restockStoreProductId);
            $sp->increment('stock', $this->restockQuantity);

            StockHistory::create([
                'store_id' => $sp->store_id,
                'product_id' => $sp->product_id,
                'supplier_id' => $sp->supplier_id,
                'user_id' => Auth::id(),
                'type' => 'in',
                'quantity' => $this->restockQuantity,
                'note' => $this->restockNote ?: 'Restock Tambah Stok',
            ]);
        });

        $this->showRestockModal = false;
        session()->flash('success', 'Restock pasokan berhasil ditambahkan.');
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
            'storeProducts' => $query->get(),
            'allMasterProducts' => Product::all(),
            'suppliers' => Supplier::all(),
        ];
    }
};
?>

<div class="space-y-6">
    <!-- Header -->
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-xl font-extrabold text-slate-800 tracking-tight flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-brand-purple-dark" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                Manajemen Stok & Harga Cabang
            </h2>
            <p class="text-xs text-slate-500 font-medium">Kelola persediaan stok dan penetapan harga jual/beli per cabang toko</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            @if(auth()->user()->isSupervisor() || auth()->user()->isSuperAdmin())
                <select wire:model.live="selectedStoreId"
                        class="px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-800 text-sm focus:ring-2 focus:ring-brand-purple">
                    @foreach($stores as $st)
                        <option value="{{ $st->id }}">{{ $st->name }}</option>
                    @endforeach
                </select>
            @endif

            @if(auth()->user()->isSuperAdmin())
                <button wire:click="openMapModal"
                        class="py-2.5 px-4 rounded-xl bg-brand-purple hover:bg-brand-purple-dark text-white font-bold text-xs shadow-md shadow-brand-purple/20 transition flex items-center gap-1.5">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>Petakan Produk ke Cabang</span>
                </button>
            @endif
        </div>
    </div>

    @if(session()->has('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-bold text-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Search input -->
    <div class="bg-white p-3 rounded-2xl border border-slate-200 shadow-sm">
        <input wire:model.live.debounce.200ms="search" type="text"
               placeholder="Cari berdasarkan nama produk atau SKU..."
               class="w-full px-4 py-2 rounded-xl border border-slate-200 text-sm font-medium text-slate-800 focus:ring-2 focus:ring-brand-purple" />
    </div>

    <!-- Mobile Stacked Cards View (visible on mobile) -->
    <div class="md:hidden space-y-3">
        @forelse($storeProducts as $sp)
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm space-y-3">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 text-slate-600 uppercase">
                            {{ $sp->product->category->name }}
                        </span>
                        <h3 class="font-bold text-slate-900 text-sm mt-1">{{ $sp->product->name }}</h3>
                        <div class="text-xs text-slate-400 font-mono">{{ $sp->product->sku }}</div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $sp->stock <= $sp->min_stock ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                        {{ $sp->stock }} {{ $sp->product->unit }}
                    </span>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs bg-slate-50 p-2.5 rounded-xl">
                    <div>
                        <span class="text-slate-500 font-medium block">Harga Beli:</span>
                        <span class="font-bold text-slate-800">Rp {{ number_format($sp->purchase_price, 0, ',', '.') }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500 font-medium block">Harga Jual:</span>
                        <span class="font-extrabold text-brand-purple-dark">Rp {{ number_format($sp->selling_price, 0, ',', '.') }}</span>
                    </div>
                </div>

                @if(auth()->user()?->isSuperAdmin())
                <button wire:click="openRestockModal({{ $sp->id }})"
                        class="w-full py-2 px-3 rounded-xl bg-brand-green-dark text-slate-900 font-bold text-xs shadow-sm hover:bg-brand-green transition flex items-center justify-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <span>+ Tambah Stok</span>
                </button>
                @endif
            </div>
        @empty
            <div class="py-8 text-center text-slate-500 bg-white rounded-2xl border border-slate-200">
                Tidak ada data stok di cabang ini.
            </div>
        @endforelse
    </div>

    <!-- Desktop Data Table View (visible on desktop) -->
    <div class="hidden md:block bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-slate-50 text-slate-600 font-bold text-xs uppercase border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3.5">SKU / Produk</th>
                    <th class="px-4 py-3.5">Kategori</th>
                    <th class="px-4 py-3.5 text-right">Harga Beli</th>
                    <th class="px-4 py-3.5 text-right">Harga Jual</th>
                    <th class="px-4 py-3.5 text-center">Stok</th>
                    <th class="px-4 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-800">
                @forelse($storeProducts as $sp)
                    <tr class="hover:bg-slate-50/80 transition">
                        <td class="px-4 py-3">
                            <div class="font-bold text-slate-900">{{ $sp->product->name }}</div>
                            <div class="text-xs text-slate-400 font-mono">{{ $sp->product->sku }}</div>
                        </td>
                        <td class="px-4 py-3 font-medium text-slate-600">
                            {{ $sp->product->category->name }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium">
                            Rp {{ number_format($sp->purchase_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-right font-extrabold text-brand-purple-dark">
                            Rp {{ number_format($sp->selling_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-1 rounded-full text-xs font-black {{ $sp->stock <= $sp->min_stock ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-700' }}">
                                {{ $sp->stock }} {{ $sp->product->unit }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if(auth()->user()?->isSuperAdmin())
                            <button wire:click="openRestockModal({{ $sp->id }})"
                                    class="py-1.5 px-3 rounded-lg bg-brand-green-dark hover:bg-brand-green text-slate-900 font-bold text-xs transition">
                                Restock
                            </button>
                            @else
                            <span class="text-xs text-slate-400 font-medium">-</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-slate-500 font-medium">
                            Tidak ada produk terdaftar untuk cabang ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Restock Modal -->
    @if($showRestockModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-xl space-y-4">
                <h3 class="text-lg font-black text-slate-900">Restock Stok Cabang</h3>

                <div>
                    <label for="restockQty" class="block text-xs font-bold text-slate-700 mb-1">Jumlah Tambahan Stok</label>
                    <input id="restockQty" wire:model="restockQuantity" type="number" min="1"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-bold text-slate-900 focus:ring-2 focus:ring-brand-purple text-base" />
                </div>

                <div>
                    <label for="restockCatatan" class="block text-xs font-bold text-slate-700 mb-1">Catatan Restock</label>
                    <input id="restockCatatan" wire:model="restockNote" type="text"
                           class="w-full px-3 py-2 rounded-xl border border-slate-300 font-medium text-slate-900 focus:ring-2 focus:ring-brand-purple text-sm" />
                </div>

                <div class="flex gap-2 pt-2">
                    <button wire:click="$set('showRestockModal', false)"
                            class="flex-1 py-2.5 rounded-xl border border-slate-300 font-bold text-xs text-slate-600 hover:bg-slate-100">
                        Batal
                    </button>
                    <button wire:click="processRestock"
                            class="flex-1 py-2.5 rounded-xl bg-brand-green-dark text-slate-900 font-black text-xs hover:bg-brand-green shadow-md">
                        Simpan Restock
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Map Product Modal (Super Admin) -->
    @if($showMapModal)
        <div class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm flex items-center justify-center p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-xl space-y-4 max-h-[90vh] overflow-y-auto">
                <h3 class="text-lg font-black text-slate-900">Petakan Produk ke Cabang</h3>

                <form wire:submit="saveStoreProduct" class="space-y-3">
                    <div>
                        <label for="masterProdSelect" class="block text-xs font-bold text-slate-700 mb-1">Pilih Produk (Katalog Master)</label>
                        <select id="masterProdSelect" wire:model="product_id" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-medium">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($allMasterProducts as $mp)
                                <option value="{{ $mp->id }}">{{ $mp->sku }} - {{ $mp->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="supplierSelect" class="block text-xs font-bold text-slate-700 mb-1">Supplier (Opsional)</label>
                        <select id="supplierSelect" wire:model="supplier_id" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-medium">
                            <option value="">-- Tanpa Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}">{{ $sup->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="purchasePriceInput" class="block text-xs font-bold text-slate-700 mb-1">Harga Beli (Rp)</label>
                            <input id="purchasePriceInput" wire:model="purchase_price" type="number" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold" />
                        </div>
                        <div>
                            <label for="sellingPriceInput" class="block text-xs font-bold text-slate-700 mb-1">Harga Jual (Rp)</label>
                            <input id="sellingPriceInput" wire:model="selling_price" type="number" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold" />
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="initialStockInput" class="block text-xs font-bold text-slate-700 mb-1">Stok Awal</label>
                            <input id="initialStockInput" wire:model="stock" type="number" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold" />
                        </div>
                        <div>
                            <label for="minStockInput" class="block text-xs font-bold text-slate-700 mb-1">Stok Minimum</label>
                            <input id="minStockInput" wire:model="min_stock" type="number" required class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-bold" />
                        </div>
                    </div>

                    <div class="flex gap-2 pt-3">
                        <button type="button" wire:click="$set('showMapModal', false)"
                                class="flex-1 py-2.5 rounded-xl border border-slate-300 font-bold text-xs text-slate-600 hover:bg-slate-100">
                            Batal
                        </button>
                        <button type="submit"
                                class="flex-1 py-2.5 rounded-xl bg-brand-purple text-white font-bold text-xs hover:bg-brand-purple-dark shadow-md">
                            Simpan Pemetaan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
