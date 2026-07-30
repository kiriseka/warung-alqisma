<?php

use App\Livewire\Buying\Index as BuyingIndex;
use App\Livewire\Reports\Index as ReportsIndex;
use App\Models\BuyingTransaction;

use App\Models\BuyingTransactionItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use App\Models\User;
use Database\Seeders\BuyingTransactionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('user can view buying creation page and submit a new buying transaction', function () {
    $store = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $kasir = User::factory()->kasir($store)->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id, 'name' => 'PT Mitra Utama']);
    $category = Category::factory()->create(['name' => 'Sembako']);
    $product = Product::factory()->create([
        'category_id' => $category->id,
        'name' => 'Minyak Goreng 2L',
        'unit' => 'BTL',
    ]);
    StoreProduct::factory()->create([
        'store_id' => $store->id,
        'product_id' => $product->id,
        'stock' => 10,
        'purchase_price' => 30000,
    ]);

    $this->actingAs($kasir);

    Livewire::test(BuyingIndex::class)
        ->set('selectedStoreId', $store->id)
        ->set('supplier_id', $supplier->id)
        ->set('invoice_code', 'INV-BUY-TEST-001')
        ->set('invoice_number', 'FAKTUR-999')
        ->set('payment_method', 'CASH')
        ->set('items.0.product_id', $product->id)
        ->set('items.0.item_name', 'Minyak Goreng 2L')
        ->set('items.0.quantity', 5)
        ->set('items.0.unit', 'BTL')
        ->set('items.0.unit_price', 32000)
        ->set('items.0.discount', 0)
        ->set('items.0.subtotal', 160000)
        ->call('save')
        ->assertRedirect(route('reports', ['tab' => 'buying']));

    expect(BuyingTransaction::where('invoice_code', 'INV-BUY-TEST-001')->count())->toBe(1);
    expect(BuyingTransactionItem::where('item_name', 'Minyak Goreng 2L')->count())->toBe(1);
    expect(StockHistory::where('note', 'like', '%INV-BUY-TEST-001%')->first()->quantity)->toBe(5);
});

test('user can view reports page buying history tab and open buying detail modal', function () {
    $this->seed(BuyingTransactionSeeder::class);

    $supervisor = User::factory()->supervisor()->create();
    $this->actingAs($supervisor);

    $buyingTx = BuyingTransaction::first();

    Livewire::test(ReportsIndex::class, ['tab' => 'buying'])
        ->assertSet('tab', 'buying')
        ->call('viewBuyingTransactionDetail', $buyingTx->id)
        ->assertSet('showBuyingDetailModal', true)
        ->assertSet('selectedBuyingTransactionId', $buyingTx->id);
});
