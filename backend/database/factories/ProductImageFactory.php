<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ProductImage>
 */
class ProductImageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'path' => $this->faker->imageUrl(1200, 1200, 'technics', true, 'product'),
            'alt_text' => $this->faker->optional()->sentence(4),
            'sort_order' => $this->faker->numberBetween(0, 5),
            'is_primary' => $this->faker->boolean(30),
        ];
    }
}
