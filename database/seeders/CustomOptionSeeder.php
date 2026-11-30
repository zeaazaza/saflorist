<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CustomOption;

class CustomOptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
{
    $options = [
        ['type' => 'flower', 'name' => 'Mawar',        'extra_price' => 0],
        ['type' => 'flower', 'name' => 'Lily',         'extra_price' => 10000],
        ['type' => 'flower', 'name' => 'Baby Breath',  'extra_price' => 5000],
        ['type' => 'color',  'name' => 'Merah',        'extra_price' => 0],
        ['type' => 'color',  'name' => 'Pink',         'extra_price' => 0],
        ['type' => 'color',  'name' => 'Putih',        'extra_price' => 0],
        ['type' => 'size',   'name' => 'Small',        'extra_price' => 0],
        ['type' => 'size',   'name' => 'Medium',       'extra_price' => 25000],
        ['type' => 'size',   'name' => 'Large',        'extra_price' => 50000],
        ['type' => 'paper',  'name' => 'Kertas Kraft', 'extra_price' => 0],
        ['type' => 'ribbon', 'name' => 'Pita Satin',   'extra_price' => 5000],
        ['type' => 'extra',  'name' => 'Kartu Ucapan', 'extra_price' => 3000],
    ];

    foreach ($options as $option) {
        CustomOption::create($option);
    }
}
    }
}
