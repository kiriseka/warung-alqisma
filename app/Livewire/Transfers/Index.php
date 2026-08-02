<?php

namespace App\Livewire\Transfers;

use App\Models\StockTransfer;
use App\Models\Store;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Transfer Stok - Al-Qisma')]
class Index extends Component
{
    public string $search = '';

    public string $statusFilter = '';

    public ?int $sourceStoreFilter = null;

    public ?int $destinationStoreFilter = null;

    public function render()
    {
        $user = Auth::user();
        $stores = Store::all();

        $query = StockTransfer::with(['sourceStore', 'destinationStore', 'sender', 'receiver', 'items.product'])
            ->latest();

        if ($user->isKasir() && $user->store_id) {
            $storeId = $user->store_id;
            $query->where(function ($q) use ($storeId) {
                $q->where('source_store_id', $storeId)
                    ->orWhere('destination_store_id', $storeId);
            });
        }

        if (! empty($this->statusFilter)) {
            $query->where('status', $this->statusFilter);
        }

        if ($this->sourceStoreFilter) {
            $query->where('source_store_id', $this->sourceStoreFilter);
        }

        if ($this->destinationStoreFilter) {
            $query->where('destination_store_id', $this->destinationStoreFilter);
        }

        if (! empty($this->search)) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('transfer_number', 'like', "%{$search}%")
                    ->orWhereHas('sourceStore', fn ($sq) => $sq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('destinationStore', fn ($dq) => $dq->where('name', 'like', "%{$search}%"))
                    ->orWhereHas('items.product', fn ($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        return view('livewire.transfers.index', [
            'transfers' => $query->get(),
            'stores' => $stores,
        ]);
    }
}
