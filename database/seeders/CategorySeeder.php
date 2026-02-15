<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Obat Flu', 'description' => 'Obat untuk mengatasi flu dan pilek'],
            ['name' => 'Vitamin', 'description' => 'Vitamin untuk menjaga kesehatan'],
            ['name' => 'Obat Anak', 'description' => 'Obat khusus untuk anak-anak'],
            ['name' => 'Obat Herbal', 'description' => 'Obat-obatan herbal alami'],
            ['name' => 'Obat Pencernaan', 'description' => 'Obat untuk masalah pencernaan'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
