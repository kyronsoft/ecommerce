<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Product> */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = 'Producto '.$this->faker->unique()->words(2, true);

        return [
            'category_id' => Category::factory(),
            'store_id' => Store::factory(),
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => 'SKU-'.Str::upper(Str::random(8)),
            'price' => 50000,
            'stock' => 10,
            'is_active' => true,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}
