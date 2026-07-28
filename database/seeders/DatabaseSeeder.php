<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create 3 branch stores
        $store1 = Store::create([
            'name' => 'Al-Qisma 1',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
        ]);

        $store2 = Store::create([
            'name' => 'Al-Qisma 2',
            'address' => 'Jl. Sudirman No. 45, Bandung',
        ]);

        $store3 = Store::create([
            'name' => 'Al-Qisma 3',
            'address' => 'Jl. Diponegoro No. 88, Surabaya',
        ]);

        $stores = [$store1, $store2, $store3];

        // Seed default users
        User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@alqisma.com',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'store_id' => null,
        ]);

        User::create([
            'name' => 'Supervisor Store',
            'username' => 'supervisor',
            'email' => 'supervisor@alqisma.com',
            'password' => Hash::make('password'),
            'role' => 'supervisor',
            'store_id' => null,
        ]);

        User::create([
            'name' => 'Kasir Al-Qisma 1',
            'username' => 'kasir1',
            'email' => 'kasir1@alqisma.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'store_id' => $store1->id,
        ]);

        User::create([
            'name' => 'Kasir Al-Qisma 2',
            'username' => 'kasir2',
            'email' => 'kasir2@alqisma.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'store_id' => $store2->id,
        ]);

        User::create([
            'name' => 'Kasir Al-Qisma 3',
            'username' => 'kasir3',
            'email' => 'kasir3@alqisma.com',
            'password' => Hash::make('password'),
            'role' => 'kasir',
            'store_id' => $store3->id,
        ]);

        // Seed Suppliers for each store
        $suppliersPerStore = [];
        foreach ($stores as $index => $store) {
            $suppliersPerStore[$store->id] = Supplier::create([
                'store_id' => $store->id,
                'name' => 'PT Supplier Utama '.($index + 1),
                'phone' => '08123456789'.$index,
            ]);
        }

        // Seed Categories
        $categories = [
            Category::create(['name' => 'Sembako & Minyak']),
            Category::create(['name' => 'Minuman Kemasan']),
            Category::create(['name' => 'Makanan Ringan']),
            Category::create(['name' => 'Bumbu Dapur']),
        ];

        // Seed Master Products
        $masterProductsData = [
            ['name' => 'Beras Pandan Wangi 5kg', 'unit' => 'pack', 'category_id' => $categories[0]->id, 'sku' => 'SKU-BRS-001'],
            ['name' => 'Minyak Goreng Bimoli 2L', 'unit' => 'botol', 'category_id' => $categories[0]->id, 'sku' => 'SKU-MYK-001'],
            ['name' => 'Gula Pasir Gulaku 1kg', 'unit' => 'pack', 'category_id' => $categories[0]->id, 'sku' => 'SKU-GLA-001'],
            ['name' => 'Teh Botol Sosro 450ml', 'unit' => 'botol', 'category_id' => $categories[1]->id, 'sku' => 'SKU-TEH-001'],
            ['name' => 'Air Mineral Aqua 600ml', 'unit' => 'botol', 'category_id' => $categories[1]->id, 'sku' => 'SKU-AQA-001'],
            ['name' => 'Indomie Goreng Spasial', 'unit' => 'pcs', 'category_id' => $categories[2]->id, 'sku' => 'SKU-NDM-001'],
            ['name' => 'Chitato Sapi Panggang 68g', 'unit' => 'pcs', 'category_id' => $categories[2]->id, 'sku' => 'SKU-CHT-001'],
            ['name' => 'Garam Dapur Cap Kapal 250g', 'unit' => 'pack', 'category_id' => $categories[3]->id, 'sku' => 'SKU-GRM-001'],
        ];

        $products = [];
        foreach ($masterProductsData as $data) {
            $products[] = Product::create($data);
        }

        // Map Master Products to each store (store_products) with local price and stock
        foreach ($stores as $store) {
            foreach ($products as $index => $product) {
                $basePurchase = ($index + 1) * 3000 + 5000;
                $baseSelling = $basePurchase + 2000;

                StoreProduct::create([
                    'store_id' => $store->id,
                    'product_id' => $product->id,
                    'supplier_id' => $suppliersPerStore[$store->id]->id,
                    'purchase_price' => $basePurchase,
                    'selling_price' => $baseSelling,
                    'stock' => 50 + ($index * 5),
                    'min_stock' => 10,
                ]);
            }
        }
    }
}
