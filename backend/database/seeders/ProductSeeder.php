<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = Brand::all();
        $leafCategories = Category::whereNotNull('parent_id')->get();

        if ($brands->isEmpty() || $leafCategories->isEmpty()) {
            return;
        }

        $placeholder = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR4AWP4z8DwHwAF5ALH4C0t0gAAAABJRU5ErkJggg==');

        $leafCategories->each(function (Category $category) use ($brands, $placeholder) {
            Product::factory()
                ->count(6)
                ->state(function () use ($category, $brands) {
                    $status = fake()->randomElement([
                        Product::STATUS_PUBLISHED,
                        Product::STATUS_PUBLISHED,
                        Product::STATUS_DRAFT,
                    ]);

                    return [
                        'category_id' => $category->id,
                        'brand_id' => $brands->random()->id,
                        'status' => $status,
                        'featured' => fake()->boolean(15),
                        'published_at' => $status === Product::STATUS_PUBLISHED ? now()->subDays(fake()->numberBetween(0, 90)) : null,
                        'price' => fake()->randomFloat(2, 500, 25000),
                        'mrp' => fake()->randomFloat(2, 700, 28000),
                        'stock' => fake()->numberBetween(10, 200),
                        'specs' => [
                            'Voltage' => fake()->numberBetween(110, 440).'V',
                            'Warranty' => fake()->numberBetween(1, 5).' years',
                            'Model' => 'WB-'.fake()->bothify('##??'),
                        ],
                    ];
                })
                ->create()
                ->each(function (Product $product) use ($placeholder) {
                    $imageCount = fake()->numberBetween(2, 4);

                    for ($i = 0; $i < $imageCount; $i++) {
                        $path = "product-images/{$product->id}/sample-".$i.'.png';
                        Storage::disk('public')->put($path, $placeholder);

                        $product->images()->create([
                            'path' => $path,
                            'alt_text' => $product->title.' image '.($i + 1),
                            'sort_order' => $i,
                            'is_primary' => $i === 0,
                        ]);
                    }
                });
        });
    }
}
