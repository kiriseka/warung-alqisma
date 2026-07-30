<?php

namespace App\Livewire\Reports;

use App\Models\BuyingTransaction;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\Layout;

use Livewire\Attributes\Title;
use Livewire\Attributes\Url;
use Livewire\Component;

#[Layout('components.layouts.app')]
#[Title('Laporan & Riwayat Pembelian - Al-Qisma')]
class Index extends Component
{
    #[Url]
    public string $tab = 'sales'; // 'sales' or 'buying'

    public string $period = 'this_month';

    public ?string $startDate = null;

    public ?string $endDate = null;

    public string $selectedStoreId = 'all';

    public ?int $selectedTransactionId = null;

    public bool $showDetailModal = false;

    public string $buyingSearch = '';

    public ?int $selectedBuyingTransactionId = null;

    public bool $showBuyingDetailModal = false;

    public function mount(?string $tab = null): void
    {
        if ($tab) {
            $this->tab = $tab;
        }

        if ($this->tab === 'buying') {
            $this->period = 'all';
            $this->startDate = null;
            $this->endDate = null;
        } else {
            $this->startDate = now()->startOfMonth()->format('Y-m-d');
            $this->endDate = now()->format('Y-m-d');
        }
    }

    public function updatedPeriod(): void
    {
        if ($this->period === 'all') {
            $this->startDate = null;
            $this->endDate = null;
        } elseif ($this->period === 'today') {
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

    public function viewBuyingTransactionDetail(int $id): void
    {
        $this->selectedBuyingTransactionId = $id;
        $this->showBuyingDetailModal = true;
    }

    public function render()
    {
        // 1. Sales Transactions Query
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

        // 2. Buying Transactions Query
        if (Schema::hasTable('buying_transactions')) {
            $buyingQuery = BuyingTransaction::with(['store', 'supplier', 'user', 'items.product']);

            if ($this->selectedStoreId !== 'all') {
                $buyingQuery->where('buying_transactions.store_id', $this->selectedStoreId);
            }

            if ($this->startDate) {
                $buyingQuery->whereDate('buying_transactions.transaction_date', '>=', $this->startDate);
            }

            if ($this->endDate) {
                $buyingQuery->whereDate('buying_transactions.transaction_date', '<=', $this->endDate);
            }

            if (! empty($this->buyingSearch)) {
                $search = $this->buyingSearch;
                $buyingQuery->where(function ($q) use ($search) {
                    $q->where('invoice_code', 'like', '%' . $search . '%')
                        ->orWhere('invoice_number', 'like', '%' . $search . '%')
                        ->orWhereHas('supplier', function ($sq) use ($search) {
                            $sq->where('name', 'like', '%' . $search . '%');
                        })
                        ->orWhereHas('items', function ($iq) use ($search) {
                            $iq->where('item_name', 'like', '%' . $search . '%');
                        });
                });
            }

            $buyingTransactions = $buyingQuery->latest('transaction_date')->get();
        } else {
            $buyingTransactions = collect();
        }

        $totalBuyingSpending = $buyingTransactions->sum('total_amount');
        $totalBuyingTransactionsCount = $buyingTransactions->count();
        $totalBuyingItemsCount = $buyingTransactions->sum('total_items');

        // 3. Stock Histories Audit Log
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
        $selectedBuyingTx = $this->selectedBuyingTransactionId ? BuyingTransaction::with(['store', 'supplier', 'user', 'items.product'])->find($this->selectedBuyingTransactionId) : null;

        return view('livewire.reports.index', [
            'stores' => Store::all(),
            'transactions' => $transactions,
            'totalRevenue' => $totalRevenue,
            'totalTransactionsCount' => $totalTransactionsCount,
            'totalItemsSold' => $totalItemsSold,
            'totalProfit' => $totalProfit,
            'buyingTransactions' => $buyingTransactions,
            'totalBuyingSpending' => $totalBuyingSpending,
            'totalBuyingTransactionsCount' => $totalBuyingTransactionsCount,
            'totalBuyingItemsCount' => $totalBuyingItemsCount,
            'stockHistories' => $stockQuery->latest('stock_histories.created_at')->limit(50)->get(),
            'selectedTransaction' => $selectedTx,
            'selectedBuyingTransaction' => $selectedBuyingTx,
        ]);
    }
}
