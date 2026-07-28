<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'sku' => 'SKU-'.strtoupper($this->faker->unique()->bothify('??###')),
            'name' => $this->faker->words(3, true),
            'unit' => $this->faker->randomElement(['pcs', 'kg', 'pack', 'botol', 'dus']),
        ];
    }
}
