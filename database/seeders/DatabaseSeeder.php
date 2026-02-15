<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@medicare.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create apoteker user
        User::create([
            'name' => 'Apoteker',
            'email' => 'apoteker@medicare.com',
            'password' => bcrypt('password'),
            'role' => 'apoteker',
        ]);

        // Create customer users
        User::factory(10)->create([
            'role' => 'customer',
        ]);

        // Run seeders
        $this->call([
            CategorySeeder::class,
            MedicineSeeder::class,
            SupplierSeeder::class,
            DiscountSeeder::class,
            OrderSeeder::class,
        ]);
    }
}
