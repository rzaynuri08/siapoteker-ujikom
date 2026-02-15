<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\Medicine;
use Carbon\Carbon;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = ['pending', 'selesai', 'dibatalkan'];
        $users = User::where('role', 'customer')->get();

        for ($i = 0; $i < 3; $i++) {
            $user = $users->random();
            $total = 0;

            $order = Order::create([
                'transaction_id' => '#TRX-' . str_pad($i + 1, 3, '0', STR_PAD_LEFT),
                'user_id' => $user->id,
                'total_amount' => 0,
                'status' => $statuses[array_rand($statuses)],
                'ordered_at' => Carbon::now()->subDays(rand(1, 30)),
            ]);

            // Add 2-3 items per order
            $medicines = Medicine::inRandomOrder()->take(rand(2, 3))->get();
            foreach ($medicines as $medicine) {
                $quantity = rand(1, 5);
                $price = $medicine->price;
                $subtotal = $quantity * $price;
                $total += $subtotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'medicine_id' => $medicine->id,
                    'quantity' => $quantity,
                    'price' => $price,
                    'subtotal' => $subtotal,
                ]);
            }

            $order->update(['total_amount' => $total]);
        }
    }
}
