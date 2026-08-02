<?php

namespace App\Livewire\Transfers;

use App\Models\Store;
use App\Models\StoreProduct;
use App\Services\StockTransferService;
use Exception;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Buat Transfer Stok - Al-Qisma')]
class Create extends Component
{
    public ?int $source_store_id = null;

    public ?int $destination_store_id = null;

    public string $note = '';

    /**
     * @var array<int, array{
     *     product_id: int,
     *     product_name: string,
     *     product_sku: string,
     *     qty_shipped: int,
     *     available_stock: int,
     *     purchase_price: float,
     *     selling_price: float
     * }>
     */
    public array $items = [];

    public ?int $selected_product_id = null;

    public int $qty_to_add = 1;

    public function mount(): void
    {
        $user = Auth::user();
        $stores = Store::all();

        if ($user->isKasir() && $user->store_id) {
            $this->source_store_id = $user->store_id;
            $otherStore = $stores->firstWhere('id', '!=', $user->store_id);
            $this->destination_store_id = $otherStore?->id;
        } else {
            $this->source_store_id = $stores->first()?->id;
            $this->destination_store_id = $stores->skip(1)->first()?->id;
        }
    }

    public function updatedSourceStoreId(): void
    {
        $this->items = [];
        $this->selected_product_id = null;
        if ($this->source_store_id === $this->destination_store_id) {
            $otherStore = Store::where('id', '!=', $this->source_store_id)->first();
            $this->destination_store_id = $otherStore?->id;
        }
    }

    public function addItem(): void
    {
        if (! $this->source_store_id) {
            $this->addError('source_store_id', 'Pilih toko asal terlebih dahulu.');
            return;
        }

        if (! $this->selected_product_id) {
            $this->addError('selected_product_id', 'Pilih produk yang akan ditransfer.');
            return;
        }

        if ($this->qty_to_add < 1) {
            $this->addError('qty_to_add', 'Jumlah minimal 1.');
            return;
        }

        /** @var StoreProduct|null $sp */
        $sp = StoreProduct::withoutGlobalScopes()
            ->where('store_id', $this->source_store_id)
            ->where('product_id', $this->selected_product_id)
            ->with('product')
            ->first();

        if (! $sp) {
            $this->addError('selected_product_id', 'Produk tidak tersedia di toko asal.');
            return;
        }

        // Check existing qty in items array
        $existingQty = 0;
        foreach ($this->items as $item) {
            if ($item['product_id'] === $sp->product_id) {
                $existingQty += $item['qty_shipped'];
            }
        }

        $totalRequested = $existingQty + $this->qty_to_add;
        if ($totalRequested > $sp->stock) {
            $this->addError('qty_to_add', "Stok toko asal hanya tersisa {$sp->stock} (sudah dipilih: {$existingQty}).");
            return;
        }

        // Add or update item
        $found = false;
        foreach ($this->items as $index => $item) {
            if ($item['product_id'] === $sp->product_id) {
                $this->items[$index]['qty_shipped'] = $totalRequested;
                $found = true;
                break;
            }
        }

        if (! $found) {
            $this->items[] = [
                'product_id' => $sp->product_id,
                'product_name' => $sp->product->name,
                'product_sku' => $sp->product->sku,
                'qty_shipped' => $this->qty_to_add,
                'available_stock' => $sp->stock,
                'purchase_price' => (float) $sp->purchase_price,
                'selling_price' => (float) $sp->selling_price,
            ];
        }

        $this->reset(['selected_product_id', 'qty_to_add']);
        $this->qty_to_add = 1;
        $this->resetErrorBag();
    }

    public function removeItem(int $index): void
    {
        unset($this->items[$index]);
        $this->items = array_values($this->items);
    }

    public function updateItemQty(int $index, int $qty): void
    {
        if (! isset($this->items[$index])) {
            return;
        }

        $sp = StoreProduct::withoutGlobalScopes()
            ->where('store_id', $this->source_store_id)
            ->where('product_id', $this->items[$index]['product_id'])
            ->first();

        $available = $sp ? $sp->stock : $this->items[$index]['available_stock'];

        if ($qty < 1) {
            $qty = 1;
        }

        if ($qty > $available) {
            $qty = $available;
            session()->flash('warning', "Stok maksimal yang tersedia adalah {$available}.");
        }

        $this->items[$index]['qty_shipped'] = $qty;
    }

    public function saveDraft(StockTransferService $service)
    {
        return $this->processTransfer($service, false);
    }

    public function dispatchNow(StockTransferService $service)
    {
        return $this->processTransfer($service, true);
    }

    private function processTransfer(StockTransferService $service, bool $dispatchImmediately)
    {
        $this->validate([
            'source_store_id' => 'required|exists:stores,id',
            'destination_store_id' => 'required|exists:stores,id|different:source_store_id',
            'items' => 'required|array|min:1',
        ], [
            'destination_store_id.different' => 'Toko tujuan harus berbeda dari toko asal.',
            'items.min' => 'Pilih minimal satu produk untuk ditransfer.',
        ]);

        try {
            $transfer = $service->createTransfer([
                'source_store_id' => $this->source_store_id,
                'destination_store_id' => $this->destination_store_id,
                'sender_id' => Auth::id(),
                'note' => $this->note,
                'items' => array_map(fn ($item) => [
                    'product_id' => $item['product_id'],
                    'qty_shipped' => $item['qty_shipped'],
                ], $this->items),
            ]);

            if ($dispatchImmediately) {
                $service->dispatchTransfer($transfer);
                session()->flash('success', "Transfer stok {$transfer->transfer_number} berhasil dibuat dan dikirim (IN_TRANSIT).");
            } else {
                session()->flash('success', "Draft transfer stok {$transfer->transfer_number} berhasil dibuat.");
            }

            return redirect()->route('transfers.show', $transfer->id);
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        $stores = Store::all();
        $sourceProducts = [];

        if ($this->source_store_id) {
            $sourceProducts = StoreProduct::withoutGlobalScopes()
                ->where('store_id', $this->source_store_id)
                ->where('stock', '>', 0)
                ->with('product')
                ->get();
        }

        return view('livewire.transfers.create', [
            'stores' => $stores,
            'sourceProducts' => $sourceProducts,
        ]);
    }
}
