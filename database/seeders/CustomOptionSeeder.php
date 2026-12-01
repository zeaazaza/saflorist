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
        ['group' => 'flower', 'name' => 'Mawar',        'extra_price' => 0],
        ['group' => 'flower', 'name' => 'Lily',         'extra_price' => 10000],
        ['group' => 'flower', 'name' => 'Baby Breath',  'extra_price' => 5000],
        ['group' => 'color',  'name' => 'Merah',        'extra_price' => 0],
        ['group' => 'color',  'name' => 'Pink',         'extra_price' => 0],
        ['group' => 'color',  'name' => 'Putih',        'extra_price' => 0],
        ['group' => 'size',   'name' => 'Small',        'extra_price' => 0],
        ['group' => 'size',   'name' => 'Medium',       'extra_price' => 25000],
        ['group' => 'size',   'name' => 'Large',        'extra_price' => 50000],
        ['group' => 'paper',  'name' => 'Kertas Kraft', 'extra_price' => 0],
        ['group' => 'ribbon', 'name' => 'Pita Satin',   'extra_price' => 5000],
        ['group' => 'extra',  'name' => 'Kartu Ucapan', 'extra_price' => 3000],
    ];

    foreach ($options as $option) {
        CustomOption::create($option);
    }
}
    }
}
