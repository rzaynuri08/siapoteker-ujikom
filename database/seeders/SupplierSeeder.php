<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Supplier;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $suppliers = [
            ['name' => 'PT Pharma Indonesia', 'address' => 'Jl. Kesehatan No. 123, Jakarta', 'phone' => '021-1234567', 'email' => 'pharma@gmail.com', 'contact_person' => 'Budi Santoso', 'bank_account' => 'BCA 1234567890', 'is_active' => true],
            ['name' => 'CV Medikasi Sehat', 'address' => 'Jl. Jati No. 45, Surabaya', 'phone' => '031-9876543', 'email' => 'medikasi@gmail.com', 'contact_person' => 'Ahmad Pratama', 'bank_account' => 'Mandiri 0987654321', 'is_active' => true],
            ['name' => 'PT Global Pharmacy', 'address' => 'Jl. Merpati No. 67, Bandung', 'phone' => '022-5555555', 'email' => 'global@gmail.com', 'contact_person' => 'Siti Nurhaliza', 'bank_account' => 'BNI 1122334455', 'is_active' => true],
            ['name' => 'Toko Obat Pusaka', 'address' => 'Jl. Raya No. 89, Medan', 'phone' => '061-1111111', 'email' => 'pusaka@gmail.com', 'contact_person' => 'Rina Sari', 'bank_account' => 'CIMB 5544332211', 'is_active' => true],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
