<?php

namespace App\Livewire\Reports;

use App\Models\StockHistory;
use App\Models\Store;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Laporan Penjualan & Keuntungan - Al-Qisma')]
class Index extends Component
{
    public string $period = 'this_month';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $selectedStoreId = 'all';

    public ?int $selectedTransactionId = null;

    public bool $showDetailModal = false;

    public function mount(): void
    {
        $this->startDate = now()->startOfMonth()->format('Y-m-d');
        $this->endDate = now()->format('Y-m-d');
    }

    public function updatedPeriod(): void
    {
        if ($this->period === 'today') {
            $this->startDate = now()->format('Y-m-d');
            $this->endDate = now()->format('Y-m-d');
        } elseif ($this->period === 'this_month') {
            $this->startDate = now()->startOfMonth()->format('Y-m-d');
            $this->endDate = now()->format('Y-m-d');
        }
    }

    public function viewTransactionDetail(int $id): void
    {
        $this->selectedTransactionId = $id;
        $this->showDetailModal = true;
    }

    public function render()
    {
        $query = Transaction::with(['store', 'user', 'transactionDetails.product']);

        if ($this->selectedStoreId !== 'all') {
            $query->where('transactions.store_id', $this->selectedStoreId);
        }

        if ($this->startDate) {
            $query->whereDate('transactions.created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $query->whereDate('transactions.created_at', '<=', $this->endDate);
        }

        $transactions = $query->latest('transactions.created_at')->get();

        $totalRevenue = $transactions->sum('total_amount');
        $totalTransactionsCount = $transactions->count();
        $totalItemsSold = 0;
        $totalProfit = 0;

        foreach ($transactions as $tx) {
            foreach ($tx->transactionDetails as $td) {
                $totalItemsSold += $td->quantity;

                $sp = DB::table('store_products')
                    ->where('store_id', $tx->store_id)
                    ->where('product_id', $td->product_id)
                    ->first();

                $purchasePrice = $sp ? (float) $sp->purchase_price : ($td->price * 0.75);
                $totalProfit += ($td->price - $purchasePrice) * $td->quantity;
            }
        }

        $stockQuery = StockHistory::with(['store', 'product', 'user', 'supplier']);

        if ($this->selectedStoreId !== 'all') {
            $stockQuery->where('stock_histories.store_id', $this->selectedStoreId);
        }

        if ($this->startDate) {
            $stockQuery->whereDate('stock_histories.created_at', '>=', $this->startDate);
        }

        if ($this->endDate) {
            $stockQuery->whereDate('stock_histories.created_at', '<=', $this->endDate);
        }

        $selectedTx = $this->selectedTransactionId ? Transaction::with(['store', 'user', 'transactionDetails.product'])->find($this->selectedTransactionId) : null;

        return view('livewire.reports.index', [
            'stores' => Store::all(),
            'transactions' => $transactions,
            'totalRevenue' => $totalRevenue,
            'totalTransactionsCount' => $totalTransactionsCount,
            'totalItemsSold' => $totalItemsSold,
            'totalProfit' => $totalProfit,
            'stockHistories' => $stockQuery->latest('stock_histories.created_at')->limit(50)->get(),
            'selectedTransaction' => $selectedTx,
        ]);
    }
}
