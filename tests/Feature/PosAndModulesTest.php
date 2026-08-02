<?php

use App\Livewire\Auth\Login;
use App\Livewire\Inventory\StoreProducts;
use App\Livewire\Pos\Index as PosIndex;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockHistory;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('user can view login page and authenticate successfully using username or email', function () {
    $store = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $kasir = User::factory()->kasir($store)->create([
        'username' => 'kasir1',
        'email' => 'kasir@alqisma.com',
        'password' => bcrypt('password'),
    ]);

    // Test Login via Username
    Livewire::test(Login::class)
        ->set('loginId', 'kasir1')
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('pos'));

    $this->assertAuthenticatedAs($kasir);

    Auth::logout();

    // Test Login via Email
    Livewire::test(Login::class)
        ->set('loginId', 'kasir@alqisma.com')
        ->set('password', 'password')
        ->call('login')
        ->assertRedirect(route('pos'));

    $this->assertAuthenticatedAs($kasir);
});

test('kasir user can search product, add to cart, and complete POS transaction', function () {
    $store = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $kasir = User::factory()->kasir($store)->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id]);
    $category = Category::factory()->create(['name' => 'Sembako']);
    $product = Product::factory()->create([
        'category_id' => $category->id,
        'sku' => 'SKU-001',
        'name' => 'Beras Pandan 5kg',
        'unit' => 'pack',
    ]);
    $storeProduct = StoreProduct::factory()->create([
        'store_id' => $store->id,
        'product_id' => $product->id,
        'supplier_id' => $supplier->id,
        'selling_price' => 75000,
        'purchase_price' => 60000,
        'stock' => 50,
    ]);

    $this->actingAs($kasir);

    Livewire::test(PosIndex::class)
        ->call('addToCart', $storeProduct->id)
        ->assertSet('cart.'.$storeProduct->id.'.quantity', 1)
        ->set('paymentMethod', 'cash')
        ->set('amountPaid', 100000)
        ->call('checkout')
        ->assertSet('showSuccessModal', true);

    expect(Transaction::count())->toBe(1);
    expect($storeProduct->fresh()->stock)->toBe(49);
    expect(StockHistory::where('type', 'out')->count())->toBe(1);
});

test('supervisor can switch stores on POS screen and process transaction', function () {
    $store1 = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $store2 = Store::factory()->create(['name' => 'Al-Qisma 2']);
    $supervisor = User::factory()->supervisor()->create();

    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);
    $sp2 = StoreProduct::factory()->create([
        'store_id' => $store2->id,
        'product_id' => $product->id,
        'selling_price' => 50000,
        'stock' => 20,
    ]);

    $this->actingAs($supervisor);

    Livewire::test(PosIndex::class)
        ->set('selectedStoreId', $store2->id)
        ->call('addToCart', $sp2->id)
        ->set('paymentMethod', 'cash')
        ->set('amountPaid', 50000)
        ->call('checkout')
        ->assertSet('showSuccessModal', true);

    expect(Transaction::where('store_id', $store2->id)->count())->toBe(1);
    expect($sp2->fresh()->stock)->toBe(19);
});

test('only superadmin can use restock feature on store products', function () {
    $store = Store::factory()->create(['name' => 'Al-Qisma 1']);
    $kasir = User::factory()->kasir($store)->create();
    $superAdmin = User::factory()->superAdmin()->create();
    $category = Category::factory()->create();
    $product = Product::factory()->create(['category_id' => $category->id]);
    $storeProduct = StoreProduct::factory()->create([
        'store_id' => $store->id,
        'product_id' => $product->id,
        'stock' => 10,
    ]);

    // Kasir cannot restock and does not see button
    $this->actingAs($kasir);
    Livewire::test(StoreProducts::class)
        ->assertDontSee('Tambah Stok')
        ->set('restockStoreProductId', $storeProduct->id)
        ->set('restockQuantity', 25)
        ->set('restockNote', 'Restock Suplier A')
        ->call('processRestock')
        ->assertForbidden();

    expect($storeProduct->fresh()->stock)->toBe(10);

    // SuperAdmin can restock and sees button
    $this->actingAs($superAdmin);
    Livewire::test(StoreProducts::class)
        ->assertSee('Tambah Stok')
        ->set('restockStoreProductId', $storeProduct->id)
        ->set('restockQuantity', 25)
        ->set('restockNote', 'Restock Suplier A')
        ->call('processRestock');

    expect($storeProduct->fresh()->stock)->toBe(35);
    expect(StockHistory::where('type', 'in')->first()->quantity)->toBe(25);
});

test('kasir user cannot access master data routes', function () {
    $store = Store::factory()->create();
    $kasir = User::factory()->kasir($store)->create();

    $this->actingAs($kasir);

    $this->get(route('master.stores'))->assertStatus(403);
    $this->get(route('master.users'))->assertStatus(403);
});
