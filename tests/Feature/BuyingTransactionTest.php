<?php

use App\Models\BuyingTransaction;
use App\Models\BuyingTransactionItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\BuyingTransactionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('buying transaction seeder populates buying history from json correctly', function () {
    $this->seed(BuyingTransactionSeeder::class);

    expect(BuyingTransaction::count())->toBe(50);
    expect(BuyingTransactionItem::count())->toBe(615);

    $firstTx = BuyingTransaction::where('invoice_code', 'INV-001')->first();
    expect($firstTx)->not->toBeNull();
    expect($firstTx->invoice_number)->toBe('T2607210148');
    expect($firstTx->supplier->name)->toBe('CV. Mitra Buana');
    expect($firstTx->items)->toHaveCount(20);
    expect($firstTx->products->count())->toBe(20);
});

test('buying transaction relationships work correctly', function () {
    $store = Store::factory()->create(['name' => 'Al-Qisma Test']);
    $supplier = Supplier::factory()->create(['store_id' => $store->id, 'name' => 'Supplier Test']);
    $category = Category::factory()->create();
    $product1 = Product::factory()->create(['category_id' => $category->id, 'name' => 'Product 1']);
    $product2 = Product::factory()->create(['category_id' => $category->id, 'name' => 'Product 2']);

    $buyingTx = BuyingTransaction::create([
        'store_id' => $store->id,
        'supplier_id' => $supplier->id,
        'invoice_code' => 'INV-TEST-001',
        'invoice_number' => 'NUM-123',
        'transaction_date' => now(),
        'total_items' => 2,
        'total_amount' => 50000,
        'payment_method' => 'CASH',
    ]);

    $item1 = BuyingTransactionItem::create([
        'buying_transaction_id' => $buyingTx->id,
        'product_id' => $product1->id,
        'item_name' => $product1->name,
        'quantity' => 2,
        'unit' => 'PCS',
        'unit_price' => 10000,
        'discount' => 0,
        'subtotal' => 20000,
    ]);

    $item2 = BuyingTransactionItem::create([
        'buying_transaction_id' => $buyingTx->id,
        'product_id' => $product2->id,
        'item_name' => $product2->name,
        'quantity' => 3,
        'unit' => 'PCS',
        'unit_price' => 10000,
        'discount' => 0,
        'subtotal' => 30000,
    ]);

    expect($buyingTx->items)->toHaveCount(2);
    expect($buyingTx->products)->toHaveCount(2);
    expect($buyingTx->supplier->id)->toBe($supplier->id);

    expect($product1->buyingTransactionItems)->toHaveCount(1);
    expect($product1->buyingTransactions)->toHaveCount(1);

    expect($supplier->buyingTransactions)->toHaveCount(1);
    expect($store->buyingTransactions)->toHaveCount(1);
});

test('store scope automatically filters buying transactions for kasir role', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);

    $kasir1 = User::factory()->kasir($store1)->create();
    $kasir2 = User::factory()->kasir($store2)->create();
    $supervisor = User::factory()->supervisor()->create();

    BuyingTransaction::create([
        'store_id' => $store1->id,
        'invoice_code' => 'INV-S1',
        'transaction_date' => now(),
        'total_items' => 1,
        'total_amount' => 10000,
    ]);

    BuyingTransaction::create([
        'store_id' => $store2->id,
        'invoice_code' => 'INV-S2',
        'transaction_date' => now(),
        'total_items' => 1,
        'total_amount' => 20000,
    ]);

    // Unauthenticated context sees all
    expect(BuyingTransaction::count())->toBe(2);

    // Kasir 1 only sees Store 1 transactions
    $this->actingAs($kasir1);
    expect(BuyingTransaction::count())->toBe(1);
    expect(BuyingTransaction::first()->store_id)->toBe($store1->id);

    // Kasir 2 only sees Store 2 transactions
    $this->actingAs($kasir2);
    expect(BuyingTransaction::count())->toBe(1);
    expect(BuyingTransaction::first()->store_id)->toBe($store2->id);

    // Supervisor sees all transactions
    $this->actingAs($supervisor);
    expect(BuyingTransaction::count())->toBe(2);
});
