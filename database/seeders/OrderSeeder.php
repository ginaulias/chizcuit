<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $aulia = User::where('email', 'pelanggan@chizcuit.com')->first();

        // Helper kecil: buat order + item-itemnya, total dihitung dari item.
        $make = function (array $data, array $items) {
            $order = Order::create($data);
            foreach ($items as [$menuName, $qty]) {
                $menu = Menu::where('name', $menuName)->firstOrFail();
                $order->items()->create([
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name,
                    'price' => $menu->price,
                    'quantity' => $qty,
                ]);
            }
            return $order;
        };

        // CZ-0997 — Aulia, Pickup, QRIS, Selesai, Rp92.400
        // 2 x ChizCuit Lotus Biscoff (42.000) = 84.000 + pajak 8.400 = 92.400
        $make([
            'code' => 'CZ-0997', 'user_id' => $aulia?->id, 'customer_name' => 'Aulia',
            'phone' => '081234567890', 'type' => 'Pickup', 'time_slot' => '13.00-14.00',
            'delivery_day' => 0, 'courier' => null, 'address' => null,
            'payment_method' => 'QRIS', 'status' => 'Selesai',
            'subtotal' => 84000, 'tax' => 8400, 'delivery_fee' => 0, 'total' => 92400,
            'created_at' => now()->subDay()->setTime(13, 5),
            'updated_at' => now()->subDay()->setTime(13, 5),
        ], [['ChizCuit Lotus Biscoff', 2]]);

        // CZ-0998 — Aulia, Delivery Gojek, Transfer, Selesai, Rp90.200
        // 4 x Bogel Durian (18.000) = 72.000 + pajak 7.200 + ongkir 11.000 = 90.200
        $make([
            'code' => 'CZ-0998', 'user_id' => $aulia?->id, 'customer_name' => 'Aulia',
            'phone' => '081234567890', 'type' => 'Delivery', 'time_slot' => '14.00-15.00',
            'delivery_day' => 0, 'courier' => 'Gojek', 'address' => 'Jl. Raya Pamulang No. 12',
            'payment_method' => 'Transfer', 'status' => 'Selesai',
            'subtotal' => 72000, 'tax' => 7200, 'delivery_fee' => 11000, 'total' => 90200,
            'created_at' => now()->subDay()->setTime(15, 20),
            'updated_at' => now()->subDay()->setTime(15, 20),
        ], [['Bogel ChizCuit Durian', 4]]);

        // CZ-1001 — Budi, Delivery Gojek, QRIS, Diproses, Rp103.400
        // 2 x ChizCuit Matcha (42.000) = 84.000 + pajak 8.400 + ongkir 11.000 = 103.400
        $make([
            'code' => 'CZ-1001', 'user_id' => null, 'customer_name' => 'Budi',
            'phone' => '0812345678', 'type' => 'Delivery', 'time_slot' => 'Sekarang',
            'delivery_day' => 0, 'courier' => 'Gojek', 'address' => 'Jl. Pahlawan No. 5, Serpong',
            'payment_method' => 'QRIS', 'status' => 'Diproses',
            'subtotal' => 84000, 'tax' => 8400, 'delivery_fee' => 11000, 'total' => 103400,
            'created_at' => now()->setTime(9, 15), 'updated_at' => now()->setTime(9, 15),
        ], [['ChizCuit Matcha', 2]]);

        // CZ-1002 — Sinta, Pickup, Bayar di kasir, Baru, Rp59.400
        // 3 x Bogel Durian (18.000) = 54.000 + pajak 5.400 = 59.400
        $make([
            'code' => 'CZ-1002', 'user_id' => null, 'customer_name' => 'Sinta',
            'phone' => '0856789012', 'type' => 'Pickup', 'time_slot' => 'Sekarang',
            'delivery_day' => 0, 'courier' => null, 'address' => null,
            'payment_method' => 'Bayar di kasir', 'status' => 'Baru',
            'subtotal' => 54000, 'tax' => 5400, 'delivery_fee' => 0, 'total' => 59400,
            'created_at' => now()->setTime(9, 40), 'updated_at' => now()->setTime(9, 40),
        ], [['Bogel ChizCuit Durian', 3]]);
    }
}
