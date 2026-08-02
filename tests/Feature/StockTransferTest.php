<?php

use App\Livewire\Transfers\Create;
use App\Livewire\Transfers\Index;
use App\Livewire\Transfers\Show;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\StockTransfer;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\User;
use App\Services\StockTransferService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('can create a stock transfer draft between stores', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store3 = Store::factory()->create(['name' => 'Al-Qisma 3']);
    $user = User::factory()->create(['store_id' => $store1->id, 'role' => 'supervisor']);

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id, 'name' => 'Air Mineral 500ml', 'sku' => 'AM500']);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 5000,
        'selling_price' => 6000,
        'stock' => 100,
        'min_stock' => 10,
    ]);

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store3->id,
        'sender_id' => $user->id,
        'note' => 'Pasokan Al-Qisma 3',
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 50],
        ],
    ]);

    expect($transfer)->not->toBeNull();
    expect($transfer->status)->toBe('pending');
    expect($transfer->transfer_number)->toStartWith('TRF-');
    expect($transfer->items)->toHaveCount(1);

    $item = $transfer->items->first();
    expect((float) $item->purchase_price)->toBe(5000.0);
    expect((float) $item->selling_price)->toBe(6000.0);
    expect($item->qty_shipped)->toBe(50);
});

test('cannot create transfer when source and destination stores are the same', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $user = User::factory()->create(['store_id' => $store1->id]);
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 5000,
        'selling_price' => 6000,
        'stock' => 100,
        'min_stock' => 10,
    ]);

    $service = new StockTransferService;

    expect(fn () => $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store1->id,
        'sender_id' => $user->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 10],
        ],
    ]))->toThrow(Exception::class);
});

test('dispatching transfer deducts stock from source store and logs out history', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);
    $user = User::factory()->create(['store_id' => $store1->id, 'role' => 'supervisor']);
    $this->actingAs($user);

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id, 'name' => 'Kopi Saset']);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 2000,
        'selling_price' => 3000,
        'stock' => 50,
        'min_stock' => 5,
    ]);

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store2->id,
        'sender_id' => $user->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 20],
        ],
    ]);

    $service->dispatchTransfer($transfer);

    $spSource = StoreProduct::withoutGlobalScopes()
        ->where('store_id', $store1->id)
        ->where('product_id', $product->id)
        ->first();

    expect($spSource->stock)->toBe(30);
    expect($transfer->fresh()->status)->toBe('in_transit');

    $history = StockHistory::withoutGlobalScopes()
        ->where('store_id', $store1->id)
        ->where('product_id', $product->id)
        ->where('type', 'out')
        ->first();

    expect($history)->not->toBeNull();
    expect($history->quantity)->toBe(20);
});

test('dispatch fails when stock in source store is insufficient', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store3 = Store::factory()->create(['name' => 'Al-Qisma 3']);
    $user = User::factory()->create(['store_id' => $store1->id]);

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 5000,
        'selling_price' => 6000,
        'stock' => 10,
        'min_stock' => 2,
    ]);

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store3->id,
        'sender_id' => $user->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 20],
        ],
    ]);

    expect(fn () => $service->dispatchTransfer($transfer))->toThrow(Exception::class);
});

test('receiving transfer at destination store increments stock and syncs purchase and selling price', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store3 = Store::factory()->create(['name' => 'Al-Qisma 3']);
    $sender = User::factory()->create(['store_id' => $store1->id, 'role' => 'supervisor']);
    $receiver = User::factory()->create(['store_id' => $store3->id, 'role' => 'kasir']);

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id, 'name' => 'Minyak Goreng 1L']);

    // Al-Qisma 1 has purchased bulk at Rp 14,000 (COGS) and sells at Rp 17,000
    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 14000,
        'selling_price' => 17000,
        'stock' => 100,
        'min_stock' => 10,
    ]);

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store3->id,
        'sender_id' => $sender->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 40],
        ],
    ]);

    $service->dispatchTransfer($transfer);

    // Receiver accepts transfer at Al-Qisma 3
    $this->actingAs($receiver);
    $service->receiveTransfer($transfer, [], $receiver->id);

    $spDest = StoreProduct::withoutGlobalScopes()
        ->where('store_id', $store3->id)
        ->where('product_id', $product->id)
        ->first();

    expect($spDest)->not->toBeNull();
    expect($spDest->stock)->toBe(40);
    expect((float) $spDest->purchase_price)->toBe(14000.0); // Synced COGS!
    expect((float) $spDest->selling_price)->toBe(17000.0); // Synced Selling Price!

    $historyDest = StockHistory::withoutGlobalScopes()
        ->where('store_id', $store3->id)
        ->where('product_id', $product->id)
        ->where('type', 'in')
        ->first();

    expect($historyDest)->not->toBeNull();
    expect($historyDest->quantity)->toBe(40);
});

test('partial receipt logs in-transit discrepancy loss adjustment', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);
    $sender = User::factory()->create(['store_id' => $store1->id]);
    $receiver = User::factory()->create(['store_id' => $store2->id]);

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 10000,
        'selling_price' => 12000,
        'stock' => 50,
        'min_stock' => 5,
    ]);

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store2->id,
        'sender_id' => $sender->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 20],
        ],
    ]);

    $service->dispatchTransfer($transfer);

    $item = $transfer->items->first();

    // Receiver confirms 18 pcs received (2 lost/damaged in transit)
    $service->receiveTransfer($transfer, [$item->id => 18], $receiver->id);

    $spDest = StoreProduct::withoutGlobalScopes()
        ->where('store_id', $store2->id)
        ->where('product_id', $product->id)
        ->first();

    expect($spDest->stock)->toBe(18);

    $adjustment = StockHistory::withoutGlobalScopes()
        ->where('store_id', $store1->id)
        ->where('product_id', $product->id)
        ->where('type', 'adjustment')
        ->first();

    expect($adjustment)->not->toBeNull();
    expect($adjustment->quantity)->toBe(-2);
});

test('cancelling in-transit transfer reverts stock to source store', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);
    $user = User::factory()->create(['store_id' => $store1->id, 'role' => 'supervisor']);
    $this->actingAs($user);

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 5000,
        'selling_price' => 7000,
        'stock' => 40,
        'min_stock' => 5,
    ]);

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store2->id,
        'sender_id' => $user->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 15],
        ],
    ]);

    $service->dispatchTransfer($transfer);

    // Stock deducted
    $spSource = StoreProduct::withoutGlobalScopes()->where('store_id', $store1->id)->where('product_id', $product->id)->first();
    expect($spSource->stock)->toBe(25);

    // Cancel transfer
    $service->cancelTransfer($transfer);

    // Stock reverted
    expect($spSource->fresh()->stock)->toBe(40);
    expect($transfer->fresh()->status)->toBe('cancelled');
});

test('transfers livewire components render successfully', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);
    $admin = User::factory()->superAdmin()->create();

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);

    StoreProduct::create([
        'store_id' => $store1->id,
        'product_id' => $product->id,
        'purchase_price' => 5000,
        'selling_price' => 7000,
        'stock' => 40,
        'min_stock' => 5,
    ]);

    $this->actingAs($admin);

    Livewire::test(Index::class)
        ->assertStatus(200)
        ->assertSee('Transfer Stok');

    Livewire::test(Create::class)
        ->assertStatus(200)
        ->assertSee('Buat Transfer Stok');

    $service = new StockTransferService;
    $transfer = $service->createTransfer([
        'source_store_id' => $store1->id,
        'destination_store_id' => $store2->id,
        'sender_id' => $admin->id,
        'items' => [
            ['product_id' => $product->id, 'qty_shipped' => 10],
        ],
    ]);

    Livewire::test(Show::class, ['transfer' => $transfer])
        ->assertStatus(200)
        ->assertSee($transfer->transfer_number);
});
