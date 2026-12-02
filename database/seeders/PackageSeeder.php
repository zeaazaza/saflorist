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
                'name'        => 'Buket Mawar Merah Edisi Ulang Tahun',
                'price'       => 350000,
                'flower_type' => 'Mawar',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Hitam',
                'size'        => 'Besar',
                'description' => 'Lilitan pita satin yang dibentuk bunga mawar sebanyak 25 tangkai, termasuk tas kertas.',
            ],
            [
                'name'        => 'Buket Boneka Biru',
                'price'       => 155000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Putih dan Biru',
                'size'        => 'Sedang',
                'description' => 'Boneka Mini ditambah hiasan 6 tangkai bunga artifisial. cocok untuk hadiah.',
            ],
            [
                'name'        => 'Buket Mawar Lily',
                'price'       => 180000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Merah Gelap dan Hitam',
                'size'        => 'Sedang',
                'description' => 'Bunga Artifisal Mawar dan Lily yang sangat elegan jika disatukan. dengan warna merah memberikan kesan mewah, termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Campuran Camilan',
                'price'       => 155000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Merah dan Hitam',
                'size'        => 'Ekstra Besar',
                'description' => 'Berisi campuran camilan, cocok untuk hadiah.',
            ],
            [
                'name'        => 'Buket Musim Gugur',
                'price'       => 180000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Putih dan Cokelat',
                'size'        => 'Sedang',
                'description' => 'Terdapat 2 jenis bunga (Artifisial dan Asli), bertema cokelat yang memberikan ketenangan. termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Kalem',
                'price'       => 45000,
                'flower_type' => 'Campur',
                'paper'       => 'Plastik',
                'paper_color' => 'Bening',
                'size'        => 'Kecil',
                'description' => 'Bunga krisan dan chamomile asli yang memberikan aroma menenangkan.',
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}