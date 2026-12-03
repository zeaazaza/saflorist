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
                'description' => 'Lilitan pita satin yang dibentuk bunga mawar sebanyak 25 tangkai. Sudah termasuk tas kertas.',
            ],
            [
                'name'        => 'Buket Boneka Biru',
                'price'       => 155000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Putih dan Biru',
                'size'        => 'Sedang',
                'description' => 'Boneka Mini ditambah hiasan 6 tangkai bunga artifisial, cocok untuk hadiah. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Mawar Lily',
                'price'       => 180000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Merah Gelap dan Hitam',
                'size'        => 'Sedang',
                'description' => 'Bunga Artifisal Mawar dan Lily yang sangat elegan jika disatukan, dengan warna merah memberikan kesan mewah. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Campuran Camilan',
                'price'       => 130000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Merah dan Hitam',
                'size'        => 'Besar',
                'description' => 'Buket camilan berisi aneka camilan favorit, pilihan praktis dan berkesan untuk berbagai momen spesial. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Musim Gugur',
                'price'       => 180000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Putih dan Cokelat',
                'size'        => 'Sedang',
                'description' => 'Terdapat 2 jenis bunga (Artifisial dan Asli), bertema cokelat yang memberikan ketenangan. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Kalem',
                'price'       => 45000,
                'flower_type' => 'Campur',
                'paper'       => 'Plastik',
                'paper_color' => 'Bening',
                'size'        => 'Kecil',
                'description' => 'Bunga krisan dan chamomile asli yang memberikan aroma menenangkan. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Bunga Kering Edelweiss',
                'price'       => 140000,
                'flower_type' => 'Edelweiss',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Cokelat Muda',
                'size'        => 'Besar',
                'description' => 'Bunga kering edelweiss yang indah dan menarik, awet sampai kapanpun. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Susu Ultra Milk',
                'price'       => 100000,
                'flower_type' => 'Susu Kotak',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Pink',
                'size'        => 'Sedang',
                'description' => 'Buket susu ultra milk 250ml yang lezat dan menyenangkan. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Thumbelina',
                'price'       => 325000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Pink Bening',
                'size'        => 'Besar',
                'description' => 'Rangkaian bunga asli bergaya ceria, dan penuh warna. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Kotak Paket Boneka',
                'price'       => 135000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Kotak Cokelat',
                'size'        => 'Besar',
                'description' => 'Paket box yang berisi boneka kecil, 3 jenis cokelat dan hiasan 1 buket bunga artifisial kecil. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Uang',
                'price'       => 160000,
                'flower_type' => 'Uang',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Biru tua',
                'size'        => 'Ekstra Besar',
                'description' => 'Buket uang lima puluh ribu dan tujuh puluh lima ribu sejumlah 40 lembar, harga belum termasuk uang. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
            [
                'name'        => 'Buket Rokok dan Kopi',
                'price'       => 120000,
                'flower_type' => 'Campur',
                'paper'       => 'Kertas Kraft',
                'paper_color' => 'Hitam',
                'size'        => 'Sedang',
                'description' => 'Buket rokok dan kopi yang cocok untuk hadiah kepada pasangan. Sudah termasuk tas kertas dan kartu ucapan.',
            ],
        ];

        foreach ($packages as $package) {
            Package::create($package);
        }
    }
}