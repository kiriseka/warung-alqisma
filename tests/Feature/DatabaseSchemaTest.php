<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database seeder populates stores and users correctly', function () {
    $this->seed();

    expect(Store::count())->toBe(3);
    expect(Store::where('name', 'Al-Qisma 1')->exists())->toBeTrue();
    expect(Store::where('name', 'Al-Qisma 2')->exists())->toBeTrue();
    expect(Store::where('name', 'Al-Qisma 3')->exists())->toBeTrue();

    expect(User::where('role', 'super_admin')->count())->toBe(1);
    expect(User::where('role', 'supervisor')->count())->toBe(1);
    expect(User::where('role', 'kasir')->count())->toBe(3);
});

test('store relationships work correctly', function () {
    $store = Store::factory()->create(['name' => 'Al-Qisma Test']);
    $user = User::factory()->kasir($store)->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id]);
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);
    $storeProduct = StoreProduct::factory()->create([
        'store_id' => $store->id,
        'product_id' => $product->id,
        'supplier_id' => $supplier->id,
    ]);

    expect($store->users)->toHaveCount(1);
    expect($store->suppliers)->toHaveCount(1);
    expect($store->storeProducts)->toHaveCount(1);
    expect($storeProduct->store->id)->toBe($store->id);
    expect($storeProduct->product->id)->toBe($product->id);
    expect($storeProduct->supplier->id)->toBe($supplier->id);
});

test('store scope automatically filters store products for kasir role', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);

    $kasir1 = User::factory()->kasir($store1)->create();
    $kasir2 = User::factory()->kasir($store2)->create();
    $supervisor = User::factory()->supervisor()->create();

    $category = Category::factory()->create();
    $product1 = Product::factory()->create(['category_id' => $category->id]);
    $product2 = Product::factory()->create(['category_id' => $category->id]);

    StoreProduct::factory()->create(['store_id' => $store1->id, 'product_id' => $product1->id]);
    StoreProduct::factory()->create(['store_id' => $store2->id, 'product_id' => $product2->id]);

    // Unauthenticated sees all in console/unauthenticated context
    expect(StoreProduct::count())->toBe(2);

    // Kasir 1 only sees Store 1 products
    $this->actingAs($kasir1);
    expect(StoreProduct::count())->toBe(1);
    expect(StoreProduct::first()->store_id)->toBe($store1->id);

    // Kasir 2 only sees Store 2 products
    $this->actingAs($kasir2);
    expect(StoreProduct::count())->toBe(1);
    expect(StoreProduct::first()->store_id)->toBe($store2->id);

    // Supervisor sees all products
    $this->actingAs($supervisor);
    expect(StoreProduct::count())->toBe(2);
});
