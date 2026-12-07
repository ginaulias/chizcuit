<?php

namespace Database\Seeders;

use App\Models\Menu;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // 13 rasa dari prototipe. Setiap rasa ada di 2 kategori:
        // "ChizCuit" Rp42.000 dan "Bogel ChizCuit" Rp18.000 = 26 menu.
        // Slug rasa sama seperti prototipe (const FL): Matcha->matcha, Blueberry->blue, dst.
        $flavors = [
            'Matcha' => 'matcha', 'Blueberry' => 'blue', 'Strawberry' => 'straw',
            'Lotus Biscoff' => 'lotus', 'Choco Malt' => 'malt', 'Tiramisu' => 'tira',
            'Double Cheese' => 'dbl', 'Black Crumble' => 'black', 'Mix Fruit' => 'mix',
            'Red Velvet' => 'red', 'Choco Chrunchy' => 'choco', 'Durian' => 'dur',
            'Mochi Filling' => 'mochi',
        ];

        $description = 'Perpaduan cream cheese yang melimpah dan biskuit premium yang renyah.';

        // Menu rekomendasi di halaman utama (sesuai prototipe).
        $recommended = ['ChizCuit Choco Chrunchy', 'Bogel ChizCuit Choco Chrunchy', 'ChizCuit Double Cheese'];

        foreach (['ChizCuit' => 42000, 'Bogel ChizCuit' => 18000] as $category => $price) {
            foreach ($flavors as $flavor => $slug) {
                // Di prototipe nama Bogel ditulis "Bogel ChizCuit {rasa}".
                $name = $category === 'ChizCuit' ? "ChizCuit {$flavor}" : "Bogel ChizCuit {$flavor}";

                Menu::create([
                    'category' => $category,
                    'name' => $name,
                    'description' => $description,
                    'price' => $price,
                    // Mochi Filling stok habis di kedua kategori.
                    'is_available' => $flavor !== 'Mochi Filling',
                    'is_recommended' => in_array($name, $recommended, true),
                    // Foto asli dari prototipe: c_<slug>.jpg / b_<slug>.jpg di public/images/menu/.
                    'image' => ($category === 'ChizCuit' ? 'c_' : 'b_').$slug.'.jpg',
                ]);
            }
        }
    }
}
