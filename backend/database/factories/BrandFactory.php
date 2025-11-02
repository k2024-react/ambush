<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Brand>
 */
class BrandFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = $this->faker->unique()->company();

        return [
            'name' => $name,
            'slug' => $name,
            'logo_path' => $this->faker->imageUrl(300, 300, 'business', true, 'brand'),
            'website_url' => $this->faker->optional()->url(),
            'is_active' => $this->faker->boolean(95),
        ];
    }
}
