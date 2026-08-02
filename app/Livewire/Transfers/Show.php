<?php

namespace App\Livewire\Transfers;

use App\Models\StockTransfer;
use App\Services\StockTransferService;
use Exception;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Detail Transfer Stok - Al-Qisma')]
class Show extends Component
{
    public StockTransfer $transfer;

    /**
     * @var array<int, int>
     */
    public array $receivedQuantities = [];

    public function mount(StockTransfer $transfer): void
    {
        $this->transfer = $transfer->load(['sourceStore', 'destinationStore', 'sender', 'receiver', 'items.product']);

        foreach ($this->transfer->items as $item) {
            $this->receivedQuantities[$item->id] = $item->qty_received ?? $item->qty_shipped;
        }
    }

    public function dispatchTransfer(StockTransferService $service): void
    {
        try {
            $this->transfer = $service->dispatchTransfer($this->transfer);
            session()->flash('success', "Transfer {$this->transfer->transfer_number} telah dikirim (IN_TRANSIT). Stok toko asal telah dikurangi.");
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function receiveTransfer(StockTransferService $service): void
    {
        try {
            $this->transfer = $service->receiveTransfer($this->transfer, $this->receivedQuantities);
            session()->flash('success', "Transfer {$this->transfer->transfer_number} telah diterima (RECEIVED). Stok & HPP/Harga Jual toko tujuan telah disinkronkan.");
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function cancelTransfer(StockTransferService $service): void
    {
        try {
            $this->transfer = $service->cancelTransfer($this->transfer);
            session()->flash('success', "Transfer {$this->transfer->transfer_number} berhasil dibatalkan.");
        } catch (Exception $e) {
            session()->flash('error', $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.transfers.show');
    }
}
