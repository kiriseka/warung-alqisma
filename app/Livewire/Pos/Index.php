<?php

namespace App\Livewire\Pos;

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

#[Layout('components.layouts.app')]
#[Title('POS Cashier - Al-Qisma')]
class Index extends Component
{
    public ?int $selectedStoreId = null;

    public string $search = '';

    public array $cart = [];

    public string $paymentMethod = 'cash';

    public float $amountPaid = 0;

    public bool $showSuccessModal = false;

    public ?array $lastTransaction = null;

    public string $activeMobileTab = 'catalog';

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

    public function updatedSelectedStoreId(): void
    {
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

                $storeProduct = StoreProduct::where('id', $item['store_product_id'])->lockForUpdate()->first();
                if ($storeProduct) {
                    $storeProduct->decrement('stock', $item['quantity']);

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

    public function render()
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

        return view('livewire.pos.index', [
            'stores' => $stores,
            'products' => $query->get(),
        ]);
    }
}
