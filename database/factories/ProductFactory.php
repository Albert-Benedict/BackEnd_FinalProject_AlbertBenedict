<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'name' => $this->faker->unique()->words(3, true),
            'price' => $this->faker->numberBetween(1000, 5000000),
            'quantity' => $this->faker->numberBetween(0, 100),
            'photo_path' => null,
        ];
    }
}
