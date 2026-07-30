<?php

namespace Database\Seeders;

use App\Models\BuyingTransaction;
use App\Models\BuyingTransactionItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;

class BuyingTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/buying_history.json');
        if (! File::exists($jsonPath)) {
            return;
        }

        $jsonContent = File::get($jsonPath);
        $invoices = json_decode($jsonContent, true);

        if (! is_array($invoices)) {
            return;
        }

        $store = Store::first() ?? Store::create([
            'name' => 'Al-Qisma 1',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
        ]);

        $defaultCategory = Category::first() ?? Category::create([
            'name' => 'General',
        ]);

        $skuCounter = 1;

        foreach ($invoices as $invoiceData) {
            $supplierName = $invoiceData['supplier_name'] ?? 'Unknown Supplier';

            $supplier = Supplier::firstOrCreate(
                [
                    'store_id' => $store->id,
                    'name' => $supplierName,
                ],
                [
                    'phone' => '0812' . rand(10000000, 99999999),
                ]
            );

            $rawDate = $invoiceData['transaction_date'] ?? null;
            try {
                $txDate = ($rawDate && $rawDate !== '-') ? Carbon::parse($rawDate) : now();
            } catch (\Throwable $e) {
                $txDate = now();
            }

            $buyingTransaction = BuyingTransaction::create([
                'store_id' => $store->id,
                'supplier_id' => $supplier->id,
                'user_id' => null,
                'invoice_code' => $invoiceData['invoice_code'],
                'invoice_number' => $invoiceData['invoice_number'],
                'transaction_date' => $txDate,
                'total_items' => $invoiceData['total_items'],
                'total_amount' => $invoiceData['total_amount'],
                'payment_method' => $invoiceData['payment_method'] ?? 'CASH',
                'cashier' => $invoiceData['cashier'],
                'source_image' => $invoiceData['source_image'],
            ]);

            foreach ($invoiceData['items'] as $itemData) {
                $itemName = $itemData['item_name'];

                $product = Product::where('name', $itemName)->first();

                if (! $product) {
                    do {
                        $sku = 'SKU-BUY-' . str_pad((string) $skuCounter++, 5, '0', STR_PAD_LEFT);
                    } while (Product::where('sku', $sku)->exists());

                    $product = Product::create([
                        'category_id' => $defaultCategory->id,
                        'sku' => $sku,
                        'name' => $itemName,
                        'unit' => $itemData['unit'] ?? 'PCS',
                    ]);
                }

                StoreProduct::firstOrCreate(
                    [
                        'store_id' => $store->id,
                        'product_id' => $product->id,
                    ],
                    [
                        'supplier_id' => $supplier->id,
                        'purchase_price' => $itemData['unit_price'],
                        'selling_price' => $itemData['unit_price'] > 0 ? $itemData['unit_price'] * 1.2 : 0,
                        'stock' => 50,
                        'min_stock' => 10,
                    ]
                );

                BuyingTransactionItem::create([
                    'buying_transaction_id' => $buyingTransaction->id,
                    'product_id' => $product->id,
                    'item_name' => $itemName,
                    'quantity' => $itemData['quantity'],
                    'unit' => $itemData['unit'] ?? 'PCS',
                    'unit_price' => $itemData['unit_price'],
                    'discount' => $itemData['discount'] ?? 0,
                    'subtotal' => $itemData['subtotal'],
                ]);
            }
        }
    }
}
