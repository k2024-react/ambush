<?php

namespace Database\Factories;

use App\Models\Brand;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        $title = ucfirst($this->faker->unique()->words(3, true));
        $status = $this->faker->randomElement(['draft', 'published', 'archived']);

        return [
            'category_id' => Category::factory(),
            'brand_id' => $this->faker->boolean(80) ? Brand::factory() : null,
            'title' => $title,
            'slug' => $title,
            'description' => $this->faker->paragraphs(3, true),
            'specs' => [
                'Voltage' => $this->faker->numberBetween(110, 240).'V',
                'Warranty' => $this->faker->numberBetween(1, 5).' years',
                'Dimensions' => $this->faker->numberBetween(10, 100).'x'.$this->faker->numberBetween(10, 100).'x'.$this->faker->numberBetween(10, 100).' cm',
            ],
            'price' => $this->faker->randomFloat(2, 10, 5000),
            'mrp' => $this->faker->randomFloat(2, 10, 6000),
            'stock' => $this->faker->numberBetween(0, 1000),
            'featured' => $this->faker->boolean(20),
            'status' => $status,
            'published_at' => $status === 'published' ? now() : null,
        ];
    }
}
