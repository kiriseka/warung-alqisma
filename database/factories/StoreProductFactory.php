<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Store;
use App\Models\StoreProduct;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoreProduct>
 */
class StoreProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $purchase = $this->faker->numberBetween(5, 500) * 1000;
        $selling = $purchase + ($this->faker->numberBetween(1, 50) * 1000);

        return [
            'store_id' => Store::factory(),
            'product_id' => Product::factory(),
            'supplier_id' => Supplier::factory(),
            'purchase_price' => $purchase,
            'selling_price' => $selling,
            'stock' => $this->faker->numberBetween(10, 200),
            'min_stock' => 5,
        ];
    }
}
