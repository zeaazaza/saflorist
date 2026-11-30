<?php

namespace Database\Seeders;

use App\Models\Package;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name'        => 'Buket Mawar Merah',
                'price'       => 150000,
                'flower_type' => 'Mawar',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Coklat',
                'size'        => 'Medium',
                'description' => '10 tangkai mawar merah dengan kertas kraft dan pita satin.',
            ],
            [
                'name'        => 'Buket Lily Pink',
                'price'       => 175000,
                'flower_type' => 'Lily',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Pink',
                'size'        => 'Small',
                'description' => '5 tangkai lily pink dengan baby breath.',
            ],
            [
                'name'        => 'Buket Mix Pastel',
                'price'       => 225000,
                'flower_type' => 'Mix',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Putih',
                'size'        => 'Large',
                'description' => 'Campuran mawar, lily, dan baby breath warna pastel.',
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}