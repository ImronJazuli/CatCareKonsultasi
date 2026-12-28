<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Royal Canin Hair & Skin Care 400g',
                'category' => 'Makanan',
                'price' => 89000,
                'stock' => 24,
                'description' => 'Makanan kering kucing dewasa untuk menjaga kesehatan kulit dan kilau bulu.',
            ],
            [
                'name' => 'Whiskas Tuna Adult Wet Food Pouch 80g',
                'category' => 'Makanan',
                'price' => 9500,
                'stock' => 45,
                'description' => 'Makanan basah rasa tuna dengan nutrisi seimbang untuk kucing dewasa.',
            ],
            [
                'name' => 'Pasir Kucing Bentonite Lavender 10L',
                'category' => 'Aksesoris',
                'price' => 65000,
                'stock' => 18,
                'is_active' => true,
                'description' => 'Pasir gumpal cepat menyerap bau dengan aroma lavender lembut dan rendah debu.',
            ],
            [
                'name' => 'Kalung Lonceng Reflektif Anti-Hilang',
                'category' => 'Aksesoris',
                'price' => 25000,
                'stock' => 30,
                'is_active' => true,
                'description' => 'Kalung adjustable untuk kucing & anjing kecil dengan lonceng dan strap reflektif.',
            ],
            [
                'name' => 'Sisir Slicker Grooming Self-Cleaning',
                'category' => 'Aksesoris',
                'price' => 48000,
                'stock' => 14,
                'is_active' => true,
                'description' => 'Sisir bulu lembut dengan tombol pelepas bulu rontok sekali tekan.',
            ],
            [
                'name' => 'Shampo Kucing & Anjing Anti-Kutu Aloe Vera 250ml',
                'category' => 'Aksesoris',
                'price' => 55000,
                'stock' => 12,
                'is_active' => true,
                'description' => 'Shampo lembut bebas paraben untuk mengurangi gatal, kutu, dan menjaga kelembapan kulit.',
            ],
            [
                'name' => 'Mangkuk Makan & Minum Ganda Stainless Anti-Semut',
                'category' => 'Aksesoris',
                'price' => 72000,
                'stock' => 4,
                'is_active' => true,
                'description' => 'Wadah makan dan minum ganda bahan stainless food-grade dengan dudukan anti-slip.',
            ],
            [
                'name' => 'Mainan Tongkat Bulu & Kring-Kring Interaktif',
                'category' => 'Aksesoris',
                'price' => 22000,
                'stock' => 28,
                'is_active' => true,
                'description' => 'Mainan pancingan bulu warna-warni untuk melatih refleks dan aktivitas fisik kucing.',
            ],
            [
                'name' => 'Vitamin Bulu & Imun Nutri-Plus Gel 50g',
                'category' => 'Vitamin & Kesehatan',
                'price' => 115000,
                'stock' => 3,
                'is_active' => false,
                'description' => 'Produk arsip lama (dinonaktifkan dari katalog Customer sesuai lingkup TA: vitamin/obat melalui resep dokter).',
            ],
            [
                'name' => 'Tas Gendong Pet Cargo Kapsul Astronot',
                'category' => 'Aksesoris',
                'price' => 185000,
                'stock' => 5,
                'is_active' => true,
                'description' => 'Tas ransel transparan dengan ventilasi udara optimal untuk perjalanan ke dokter hewan.',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(
                ['name' => $item['name']],
                $item
            );
        }
    }
}
