<?php

namespace Database\Seeders;

use App\Models\CustomOption;
use Illuminate\Database\Seeder;

class CustomOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $options = [

            ['type' => 'flower_type', 'name' => 'Bunga Fresh',      'extra_price' => 0],
            ['type' => 'flower_type', 'name' => 'Bunga Artifisial', 'extra_price' => 0],
            ['type' => 'flower_type', 'name' => 'Bunga Lilitan Pita Satin', 'extra_price' => 20000],

            ['type' => 'flower', 'name' => 'Mawar',        'extra_price' => 0],
            ['type' => 'flower', 'name' => 'Lily',         'extra_price' => 10000],
            ['type' => 'flower', 'name' => 'Baby Breath',  'extra_price' => 5000],
            ['type' => 'flower', 'name' => 'Tulip',        'extra_price' => 10000],
            ['type' => 'flower', 'name' => 'Peony',          'extra_price' => 5000],
            ['type' => 'flower', 'name' => 'Krisan',          'extra_price' => 5000],
            ['type' => 'flower', 'name' => 'Mix',          'extra_price' => 0],

            ['type' => 'color',  'name' => 'Merah',        'extra_price' => 0],
            ['type' => 'color',  'name' => 'Pink',         'extra_price' => 0],
            ['type' => 'color',  'name' => 'Putih',        'extra_price' => 0],
            ['type' => 'color',  'name' => 'Biru',         'extra_price' => 0],
            ['type' => 'color',  'name' => 'Hitam',        'extra_price' => 0],

            ['type' => 'size',   'name' => 'Kecil',        'extra_price' => 0],
            ['type' => 'size',   'name' => 'Sedang',       'extra_price' => 30000],
            ['type' => 'size',   'name' => 'Besar',        'extra_price' => 40000],
            ['type' => 'size',   'name' => 'Ekstra Besar',        'extra_price' => 50000],

            ['type' => 'paper',  'name' => 'Kertas Kraft', 'extra_price' => 0],
            ['type' => 'paper',  'name' => 'Metalik',   'extra_price' => 5000],

            ['type' => 'ribbon', 'name' => 'Pita Satin Pink',   'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Pita Satin Hitam',  'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Pita Satin Cokelat','extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Pita Satin Merah',  'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Pita Satin Putih',  'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Pita Satin Emas',  'extra_price' => 0],

            ['type' => 'extra',  'name' => 'Kartu Ucapan',  'extra_price' => 2000],
            ['type' => 'extra',  'name' => 'Boneka Kecil', 'extra_price' => 2000],
        ];

        foreach ($options as $option) {
            CustomOption::updateOrCreate(
                ['type' => $option['type'], 'name' => $option['name']],
                ['extra_price' => $option['extra_price'], 'is_active' => true]
            );
        }
    }
}