<?php

namespace App\Livewire\Buying;

use App\Models\BuyingTransaction;
use App\Models\BuyingTransactionItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Tambah Transaksi Pembelian - Al-Qisma')]
class Index extends Component
{
    public ?int $selectedStoreId = null;

    public ?int $supplier_id = null;

    public string $new_supplier_name = '';

    public string $invoice_code = '';

    public ?string $invoice_number = null;

    public string $transaction_date = '';

    public string $payment_method = 'CASH';

    public string $cashier = '';

    public string $source_image = '';

    /**
     * @var array<int, array{product_id: ?int, item_name: string, quantity: float, unit: string, unit_price: float, discount: float, subtotal: float}>
     */
    public array $items = [];

    public bool $update_stock = true;

    public function mount(): void
    {
        $user = Auth::user();

        if ($user->isKasir()) {
            $this->selectedStoreId = $user->store_id;
        } else {
            $firstStore = Store::first();
            $this->selectedStoreId = $firstStore?->id;
        }

        $this->cashier = $user->name;
        $this->transaction_date = now()->format('Y-m-d\TH:i');
        $this->generateInvoiceCode();
        $this->addItemRow();
    }

    public function generateInvoiceCode(): void
    {
        $dateStr = now()->format('Ymd');
        $random = strtoupper(substr(uniqid(), -4));
        $this->invoice_code = 'INV-BUY-' . $dateStr . '-' . $random;
    }

    public function addItemRow(): void
    {
        $this->items[] = [
            'product_id' => null,
            'item_name' => '',
            'quantity' => 1,
            'unit' => 'PCS',
            'unit_price' => 0,
            'discount' => 0,
            'subtotal' => 0,
        ];
    }

    public function removeItemRow(int $index): void
    {
        if (count($this->items) > 1) {
            unset($this->items[$index]);
            $this->items = array_values($this->items);
        }
    }

    public function updatedItems($value, $key): void
    {
        $parts = explode('.', $key);
        if (count($parts) === 2) {
            $index = (int) $parts[0];
            $field = $parts[1];

            if ($field === 'product_id' && ! empty($value)) {
                $product = Product::find($value);
                if ($product) {
                    $this->items[$index]['item_name'] = $product->name;
                    $this->items[$index]['unit'] = $product->unit ?: 'PCS';

                    $sp = StoreProduct::where('store_id', $this->selectedStoreId)
                        ->where('product_id', $product->id)
                        ->first();

                    if ($sp) {
                        $this->items[$index]['unit_price'] = (float) $sp->purchase_price;
                    }
                }
            }

            $qty = (float) ($this->items[$index]['quantity'] ?? 0);
            $price = (float) ($this->items[$index]['unit_price'] ?? 0);
            $discount = (float) ($this->items[$index]['discount'] ?? 0);

            $this->items[$index]['subtotal'] = max(0, ($qty * $price) - $discount);
        }
    }

    public function getTotalAmountProperty(): float
    {
        return array_reduce($this->items, fn ($sum, $item) => $sum + (float) ($item['subtotal'] ?? 0), 0.0);
    }

    public function getTotalItemsProperty(): int
    {
        return array_reduce($this->items, fn ($sum, $item) => $sum + (int) ($item['quantity'] ?? 0), 0);
    }

    public function save()
    {
        $this->validate([
            'selectedStoreId' => 'required|exists:stores,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'new_supplier_name' => 'required_without:supplier_id|nullable|string|max:255',
            'invoice_code' => 'required|string|max:100',
            'invoice_number' => 'nullable|string|max:100',
            'transaction_date' => 'required|string',
            'payment_method' => 'required|string',
            'cashier' => 'nullable|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:255',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        DB::transaction(function () {
            $storeId = $this->selectedStoreId;

            // Resolve or create supplier
            if ($this->supplier_id) {
                $supplier = Supplier::find($this->supplier_id);
            } elseif (! empty($this->new_supplier_name)) {
                $supplier = Supplier::firstOrCreate([
                    'store_id' => $storeId,
                    'name' => trim($this->new_supplier_name),
                ], [
                    'phone' => '-',
                ]);
            } else {
                $supplier = Supplier::firstOrCreate([
                    'store_id' => $storeId,
                    'name' => 'Supplier Umum',
                ]);
            }

            $defaultCategory = Category::first() ?? Category::create(['name' => 'General']);

            $buyingTx = BuyingTransaction::create([
                'store_id' => $storeId,
                'supplier_id' => $supplier?->id,
                'user_id' => Auth::id(),
                'invoice_code' => $this->invoice_code,
                'invoice_number' => $this->invoice_number,
                'transaction_date' => Carbon::parse($this->transaction_date),
                'total_items' => $this->getTotalItemsProperty(),
                'total_amount' => $this->getTotalAmountProperty(),
                'payment_method' => $this->payment_method,
                'cashier' => $this->cashier ?: Auth::user()->name,
                'source_image' => $this->source_image ?: null,
            ]);

            foreach ($this->items as $itemData) {
                $productId = $itemData['product_id'] ?? null;
                $itemName = trim($itemData['item_name']);

                if (! $productId) {
                    $product = Product::where('name', $itemName)->first();
                    if (! $product) {
                        $sku = 'SKU-BUY-' . strtoupper(substr(uniqid(), -6));
                        $product = Product::create([
                            'category_id' => $defaultCategory->id,
                            'sku' => $sku,
                            'name' => $itemName,
                            'unit' => $itemData['unit'] ?: 'PCS',
                        ]);
                    }
                    $productId = $product->id;
                } else {
                    $product = Product::find($productId);
                }

                $qty = (float) $itemData['quantity'];
                $price = (float) $itemData['unit_price'];
                $discount = (float) ($itemData['discount'] ?? 0);
                $subtotal = max(0, ($qty * $price) - $discount);

                BuyingTransactionItem::create([
                    'buying_transaction_id' => $buyingTx->id,
                    'product_id' => $productId,
                    'item_name' => $itemName,
                    'quantity' => $qty,
                    'unit' => $itemData['unit'] ?: 'PCS',
                    'unit_price' => $price,
                    'discount' => $discount,
                    'subtotal' => $subtotal,
                ]);

                if ($this->update_stock && $productId) {
                    $sp = StoreProduct::firstOrCreate(
                        [
                            'store_id' => $storeId,
                            'product_id' => $productId,
                        ],
                        [
                            'supplier_id' => $supplier?->id,
                            'purchase_price' => $price,
                            'selling_price' => $price > 0 ? $price * 1.2 : 0,
                            'stock' => 0,
                            'min_stock' => 5,
                        ]
                    );

                    $sp->increment('stock', (int) ceil($qty));
                    $sp->update(['purchase_price' => $price]);

                    StockHistory::create([
                        'store_id' => $storeId,
                        'product_id' => $productId,
                        'supplier_id' => $supplier?->id,
                        'user_id' => Auth::id(),
                        'type' => 'in',
                        'quantity' => (int) ceil($qty),
                        'note' => 'Pembelian / Kulakan Inv: ' . $this->invoice_code,
                    ]);
                }
            }
        });

        session()->flash('success', 'Transaksi Pembelian berhasil disimpan dan stok produk telah diperbarui!');
        return redirect()->route('reports', ['tab' => 'buying']);
    }

    public function render()
    {
        $user = Auth::user();
        $stores = ($user->isSuperAdmin() || $user->isSupervisor()) ? Store::all() : Store::where('id', $user->store_id)->get();

        return view('livewire.buying.index', [
            'stores' => $stores,
            'suppliers' => Supplier::where('store_id', $this->selectedStoreId)->get(),
            'products' => Product::orderBy('name')->get(),
        ]);
    }
}
