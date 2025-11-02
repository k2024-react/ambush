<?php

namespace Database\Seeders;

use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Database\Seeder;

class EnquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = Product::all();

        Enquiry::factory()
            ->count(40)
            ->create()
            ->each(function (Enquiry $enquiry) use ($products) {
                if ($products->isNotEmpty() && fake()->boolean(70)) {
                    $enquiry->product_id = $products->random()->id;
                }

                if ($enquiry->status === Enquiry::STATUS_IN_PROGRESS && ! $enquiry->first_viewed_at) {
                    $enquiry->first_viewed_at = now()->subDays(fake()->numberBetween(1, 5));
                }

                if ($enquiry->status === Enquiry::STATUS_CLOSED && ! $enquiry->closed_at) {
                    $enquiry->first_viewed_at = now()->subDays(fake()->numberBetween(2, 7));
                    $enquiry->closed_at = now()->subDays(fake()->numberBetween(0, 2));
                }

                $enquiry->save();
            });
    }
}
