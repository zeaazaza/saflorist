<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [
            'buket'           => ['Buket', 'flower1'],
            'monobuket'       => ['Monobuket', 'flower2'],
            'bunga-dalam-box' => ['Bunga dalam box', 'box-seam'],
            'rangkaian'       => ['Rangkaian', 'flower3'],
            'pernikahan'      => ['Pernikahan', 'heart'],
            'hadiah'          => ['Hadiah', 'gift'],
        ];

        $ids = [];
        foreach ($cats as $slug => [$name, $icon]) {
            $ids[$slug] = Category::updateOrCreate(['slug' => $slug], ['name' => $name, 'icon' => $icon])->id;
        }

        // [kategori, nama, slug, harga mulai, ready, terjual, deskripsi]
        $products = [
            ['buket', 'Buket Mawar Merah', 'buket-mawar-merah', 150000, true, 24, '10 tangkai mawar merah dengan kertas kraft dan pita satin.'],
            ['buket', 'Buket Mix Pastel', 'buket-mix-pastel', 225000, true, 12, 'Campuran mawar, lily, dan baby breath warna pastel.'],
            ['buket', 'Buket Lily Pink', 'buket-lily-pink', 175000, false, 8, '5 tangkai lily pink dengan baby breath.'],
            ['monobuket', 'Tulip Segar', 'tulip-segar', 120000, false, 5, 'Satu jenis bunga tulip, dirangkai sederhana.'],
            ['bunga-dalam-box', 'Mawar Box', 'mawar-box', 200000, true, 17, 'Mawar segar dalam box bulat siap hadiah.'],
            ['rangkaian', 'Rangkaian Meja', 'rangkaian-meja', 175000, false, 3, 'Rangkaian bunga untuk meja tamu atau kantor.'],
            ['pernikahan', 'Buket Pengantin', 'buket-pengantin', 350000, false, 6, 'Buket putih untuk pengantin, bisa disesuaikan.'],
            ['hadiah', 'Boneka dan Bunga', 'boneka-dan-bunga', 210000, true, 9, 'Buket kecil dengan boneka, cocok untuk kado.'],
        ];

        foreach ($products as [$cat, $name, $slug, $price, $ready, $sold, $desc]) {
            Product::updateOrCreate(['slug' => $slug], [
                'category_id'  => $ids[$cat],
                'name'         => $name,
                'description'  => $desc,
                'price_start'  => $price,
                'is_ready'     => $ready,
                'is_active'    => true,
                'sold_count'   => $sold,
            ]);
        }
    }
}