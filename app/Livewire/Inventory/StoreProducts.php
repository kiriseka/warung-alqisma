<?php

namespace App\Livewire\Inventory;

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

#[Layout('components.layouts.app')]
#[Title('Stok Cabang - Al-Qisma')]
class StoreProducts extends Component
{
    public ?int $selectedStoreId = null;

    public string $search = '';

    public bool $showMapModal = false;

    public bool $showRestockModal = false;

    public ?int $product_id = null;

    public ?int $supplier_id = null;

    public float $purchase_price = 0;

    public float $selling_price = 0;

    public int $stock = 0;

    public int $min_stock = 5;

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
        $this->restockNote = 'Tambah Stok Pasokan Supplier';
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
                'note' => $this->restockNote ?: 'Penambahan Stok',
            ]);
        });

        $this->showRestockModal = false;
        session()->flash('success', 'Tambah stok pasokan berhasil disimpan.');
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

        return view('livewire.inventory.store-products', [
            'stores' => $stores,
            'storeProducts' => $query->get(),
            'allMasterProducts' => Product::all(),
            'suppliers' => Supplier::all(),
        ]);
    }
}
