<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => User::ROLE_ADMIN,
        ]);

        User::factory()->create([
            'name' => 'Sales User',
            'email' => 'sales@example.com',
            'role' => User::ROLE_SALES,
        ]);

        User::factory()->count(3)->create([
            'role' => User::ROLE_VIEWER,
        ]);

        $this->call([
            CategorySeeder::class,
            BrandSeeder::class,
            ProductSeeder::class,
            EnquirySeeder::class,
        ]);
    }
}
