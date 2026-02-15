<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Medicine;

class MedicineSeeder extends Seeder
{
    public function run(): void
    {
        $medicines = [
            ['name' => 'Paracetamol 500mg', 'code' => 'PCM001', 'description' => 'Obat penurun panas dan pereda nyeri', 'category_id' => 1, 'price' => 12000, 'stock' => 1234, 'min_stock' => 10, 'composition' => 'Paracetamol', 'manufacturer' => 'Pharma'],
            ['name' => 'Amoxicillin 250mg', 'code' => 'AMX001', 'description' => 'Antibiotik untuk infeksi bakteri', 'category_id' => 1, 'price' => 25000, 'stock' => 987, 'min_stock' => 10, 'composition' => 'Amoxicillin', 'manufacturer' => 'Pharma'],
            ['name' => 'Ibuprofen 400mg', 'code' => 'IBU001', 'description' => 'Obat anti inflamasi dan pereda nyeri', 'category_id' => 1, 'price' => 45000, 'stock' => 756, 'min_stock' => 15, 'composition' => 'Ibuprofen', 'manufacturer' => 'Pharma'],
            ['name' => 'Cetirizine 10mg', 'code' => 'CET001', 'description' => 'Obat alergi dan gatal-gatal', 'category_id' => 1, 'price' => 18000, 'stock' => 543, 'min_stock' => 10, 'composition' => 'Cetirizine', 'manufacturer' => 'Pharma'],
            ['name' => 'Omeprazole 20mg', 'code' => 'OME001', 'description' => 'Obat untuk masalah lambung', 'category_id' => 5, 'price' => 25000, 'stock' => 432, 'min_stock' => 10, 'composition' => 'Omeprazole', 'manufacturer' => 'Pharma'],
            ['name' => 'Vitamin C 1000mg', 'code' => 'VIT001', 'description' => 'Vitamin untuk meningkatkan imun', 'category_id' => 2, 'price' => 45000, 'stock' => 890, 'min_stock' => 20, 'composition' => 'Vitamin C', 'manufacturer' => 'Pharma'],
            ['name' => 'Vitamin D3 1000iu', 'code' => 'VIT002', 'description' => 'Vitamin D untuk kesehatan tulang', 'category_id' => 2, 'price' => 35000, 'stock' => 567, 'min_stock' => 15, 'composition' => 'Vitamin D3', 'manufacturer' => 'Pharma'],
            ['name' => 'Multivitamin', 'code' => 'VIT003', 'description' => 'Kombinasi vitamin lengkap', 'category_id' => 2, 'price' => 50000, 'stock' => 234, 'min_stock' => 10, 'composition' => 'Multi vitamin', 'manufacturer' => 'Pharma'],
        ];

        foreach ($medicines as $medicine) {
            Medicine::create($medicine);
        }
    }
}
