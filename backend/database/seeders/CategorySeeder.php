<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rootCategories = [
            ['name' => 'LED Lighting', 'description' => 'Indoor and outdoor LED fixtures for industrial and commercial spaces.'],
            ['name' => 'Cable Management', 'description' => 'Trays, ducts, and accessories to organise complex wiring.'],
            ['name' => 'Switchgear & Control', 'description' => 'Breakers, control panels, and power distribution products.'],
            ['name' => 'Safety & Signage', 'description' => 'Emergency lighting, exit signage, and protective accessories.'],
        ];

        foreach ($rootCategories as $order => $data) {
            $category = Category::create([
                'name' => $data['name'],
                'description' => $data['description'],
                'menu_order' => $order,
                'is_active' => true,
            ]);

            Category::factory()
                ->count(4)
                ->state(fn () => [
                    'parent_id' => $category->id,
                    'is_active' => true,
                ])
                ->create();
        }
    }
}
