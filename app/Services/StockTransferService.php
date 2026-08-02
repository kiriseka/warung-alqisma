<?php

namespace App\Services;

use App\Models\StockHistory;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\StoreProduct;
use Exception;
use Illuminate\Support\Facades\DB;

class StockTransferService
{
    /**
     * Create a new stock transfer draft or ready for dispatch.
     *
     * @param  array{
     *     source_store_id: int,
     *     destination_store_id: int,
     *     sender_id: int,
     *     note?: string|null,
     *     items: array<int, array{product_id: int, qty_shipped: int}>
     * }  $data
     */
    public function createTransfer(array $data): StockTransfer
    {
        if ($data['source_store_id'] === $data['destination_store_id']) {
            throw new Exception('Source store and destination store cannot be the same.');
        }

        if (empty($data['items'])) {
            throw new Exception('Transfer must contain at least one item.');
        }

        return DB::transaction(function () use ($data) {
            $transferNumber = $this->generateTransferNumber();

            /** @var StockTransfer $transfer */
            $transfer = StockTransfer::create([
                'transfer_number' => $transferNumber,
                'source_store_id' => $data['source_store_id'],
                'destination_store_id' => $data['destination_store_id'],
                'sender_id' => $data['sender_id'],
                'status' => 'pending',
                'note' => $data['note'] ?? null,
            ]);

            foreach ($data['items'] as $itemData) {
                /** @var StoreProduct|null $sourceStoreProduct */
                $sourceStoreProduct = StoreProduct::withoutGlobalScopes()
                    ->where('store_id', $data['source_store_id'])
                    ->where('product_id', $itemData['product_id'])
                    ->first();

                if (! $sourceStoreProduct) {
                    throw new Exception("Product ID {$itemData['product_id']} does not exist in source store.");
                }

                StockTransferItem::create([
                    'stock_transfer_id' => $transfer->id,
                    'product_id' => $itemData['product_id'],
                    'qty_shipped' => $itemData['qty_shipped'],
                    'purchase_price' => $sourceStoreProduct->purchase_price,
                    'selling_price' => $sourceStoreProduct->selling_price,
                ]);
            }

            return $transfer->load(['sourceStore', 'destinationStore', 'sender', 'items.product']);
        });
    }

    /**
     * Dispatch stock from source store with pessimistic locking.
     */
    public function dispatchTransfer(StockTransfer $transfer): StockTransfer
    {
        if ($transfer->status !== 'pending') {
            throw new Exception("Only pending transfers can be dispatched. Current status: {$transfer->status}");
        }

        return DB::transaction(function () use ($transfer) {
            foreach ($transfer->items as $item) {
                /** @var StoreProduct $sourceStoreProduct */
                $sourceStoreProduct = StoreProduct::withoutGlobalScopes()
                    ->where('store_id', $transfer->source_store_id)
                    ->where('product_id', $item->product_id)
                    ->lockForUpdate()
                    ->first();

                if (! $sourceStoreProduct) {
                    throw new Exception("Product {$item->product->name} not found in source store.");
                }

                if ($sourceStoreProduct->stock < $item->qty_shipped) {
                    throw new Exception("Stok tidak mencukupi untuk {$item->product->name} di toko asal. Tersedia: {$sourceStoreProduct->stock}, Diminta: {$item->qty_shipped}");
                }

                // 1. Deduct stock from source store
                $sourceStoreProduct->decrement('stock', $item->qty_shipped);

                // 2. Log 'out' movement in stock_histories
                StockHistory::create([
                    'store_id' => $transfer->source_store_id,
                    'product_id' => $item->product_id,
                    'user_id' => auth()->id() ?? $transfer->sender_id,
                    'type' => 'out',
                    'quantity' => $item->qty_shipped,
                    'note' => "Transfer Stok Keluar ke {$transfer->destinationStore->name} ({$transfer->transfer_number})",
                ]);
            }

            // 3. Mark transfer as in_transit
            $transfer->update([
                'status' => 'in_transit',
                'shipped_at' => now(),
            ]);

            return $transfer->fresh();
        });
    }

    /**
     * Receive stock at destination store and sync COGS & selling prices.
     *
     * @param  array<int, int>  $receivedQuantities  [item_id => qty_received]
     */
    public function receiveTransfer(StockTransfer $transfer, array $receivedQuantities = [], ?int $receiverId = null): StockTransfer
    {
        if ($transfer->status !== 'in_transit') {
            throw new Exception("Hanya transfer dengan status 'in_transit' yang dapat diterima. Status saat ini: {$transfer->status}");
        }

        return DB::transaction(function () use ($transfer, $receivedQuantities, $receiverId) {
            foreach ($transfer->items as $item) {
                $qtyReceived = isset($receivedQuantities[$item->id]) ? (int) $receivedQuantities[$item->id] : $item->qty_shipped;

                if ($qtyReceived < 0 || $qtyReceived > $item->qty_shipped) {
                    throw new Exception("Jumlah diterima untuk {$item->product->name} tidak valid (0 - {$item->qty_shipped}).");
                }

                // 1. Find or create StoreProduct record for destination store
                /** @var StoreProduct $destStoreProduct */
                $destStoreProduct = StoreProduct::withoutGlobalScopes()->firstOrCreate(
                    [
                        'store_id' => $transfer->destination_store_id,
                        'product_id' => $item->product_id,
                    ],
                    [
                        'supplier_id' => null,
                        'stock' => 0,
                        'min_stock' => 10,
                        'purchase_price' => $item->purchase_price,
                        'selling_price' => $item->selling_price,
                    ]
                );

                // 2. Increment stock & sync COGS & selling price
                $destStoreProduct->increment('stock', $qtyReceived);
                $destStoreProduct->update([
                    'purchase_price' => $item->purchase_price,
                    'selling_price' => $item->selling_price,
                ]);

                // 3. Log 'in' movement in stock_histories for destination store
                StockHistory::create([
                    'store_id' => $transfer->destination_store_id,
                    'product_id' => $item->product_id,
                    'user_id' => $receiverId ?? auth()->id(),
                    'type' => 'in',
                    'quantity' => $qtyReceived,
                    'note' => "Transfer Stok Masuk dari {$transfer->sourceStore->name} ({$transfer->transfer_number})",
                ]);

                // 4. Handle Discrepancy (lost/damaged in transit)
                if ($qtyReceived < $item->qty_shipped) {
                    $lossQty = $item->qty_shipped - $qtyReceived;
                    StockHistory::create([
                        'store_id' => $transfer->source_store_id,
                        'product_id' => $item->product_id,
                        'user_id' => $receiverId ?? auth()->id(),
                        'type' => 'adjustment',
                        'quantity' => -$lossQty,
                        'note' => "Selisih/Kerusakan Transit pada Transfer {$transfer->transfer_number}",
                    ]);
                }

                $item->update(['qty_received' => $qtyReceived]);
            }

            $transfer->update([
                'status' => 'received',
                'receiver_id' => $receiverId ?? auth()->id(),
                'received_at' => now(),
            ]);

            return $transfer->fresh();
        });
    }

    /**
     * Cancel a transfer. Reverts stock if in_transit.
     */
    public function cancelTransfer(StockTransfer $transfer): StockTransfer
    {
        if ($transfer->status === 'received') {
            throw new Exception('Transfer yang sudah diterima tidak dapat dibatalkan.');
        }

        if ($transfer->status === 'cancelled') {
            return $transfer;
        }

        return DB::transaction(function () use ($transfer) {
            if ($transfer->status === 'in_transit') {
                foreach ($transfer->items as $item) {
                    /** @var StoreProduct $sourceStoreProduct */
                    $sourceStoreProduct = StoreProduct::withoutGlobalScopes()
                        ->where('store_id', $transfer->source_store_id)
                        ->where('product_id', $item->product_id)
                        ->lockForUpdate()
                        ->first();

                    if ($sourceStoreProduct) {
                        $sourceStoreProduct->increment('stock', $item->qty_shipped);

                        StockHistory::create([
                            'store_id' => $transfer->source_store_id,
                            'product_id' => $item->product_id,
                            'user_id' => auth()->id(),
                            'type' => 'in',
                            'quantity' => $item->qty_shipped,
                            'note' => "Pengembalian Stok karena Pembatalan Transfer ({$transfer->transfer_number})",
                        ]);
                    }
                }
            }

            $transfer->update([
                'status' => 'cancelled',
            ]);

            return $transfer->fresh();
        });
    }

    /**
     * Generate unique transfer number TRF-YYYYMMDD-XXXX.
     */
    private function generateTransferNumber(): string
    {
        $datePrefix = 'TRF-'.now()->format('Ymd');
        $countToday = StockTransfer::where('transfer_number', 'like', "{$datePrefix}-%")->count();
        $sequence = str_pad((string) ($countToday + 1), 4, '0', STR_PAD_LEFT);

        return "{$datePrefix}-{$sequence}";
    }
}
