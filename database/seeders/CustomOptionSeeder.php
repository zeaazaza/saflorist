<?php

namespace Database\Seeders;

use App\Models\CustomOption;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CustomOptionSeeder extends Seeder
{
    /**
     * Pilihan form custom. Aman dijalankan berulang:
     *   php artisan db:seed --class=CustomOptionSeeder
     * Pilihan di database yang tidak ada di daftar ini dinonaktifkan (is_active = false),
     * bukan dihapus, jadi bisa diaktifkan lagi lewat halaman admin Opsi Custom.
     */
    public function run(): void
    {
        // nama kolom pengelompokan berbeda antar versi migrasi: `group` (skema 30 Nov) atau `type` (skema lama)
        $col = Schema::hasColumn('custom_options', 'group') ? 'group' : 'type';

        $options = [

            ['type' => 'flower_type', 'name' => 'Bunga Fresh',              'extra_price' => 0],
            ['type' => 'flower_type', 'name' => 'Bunga Artifisial',         'extra_price' => 0],
            ['type' => 'flower_type', 'name' => 'Bunga Lilitan Pita Satin', 'extra_price' => 20000],

            ['type' => 'flower', 'name' => 'Mawar',       'extra_price' => 0],
            ['type' => 'flower', 'name' => 'Lily',        'extra_price' => 10000],
            ['type' => 'flower', 'name' => 'Baby Breath', 'extra_price' => 5000],
            ['type' => 'flower', 'name' => 'Tulip',       'extra_price' => 10000],
            ['type' => 'flower', 'name' => 'Peony',       'extra_price' => 5000],
            ['type' => 'flower', 'name' => 'Krisan',      'extra_price' => 5000],
            ['type' => 'flower', 'name' => 'Mix',         'extra_price' => 0],

            ['type' => 'color', 'name' => 'Merah',       'extra_price' => 0],
            ['type' => 'color', 'name' => 'Pink',        'extra_price' => 0],
            ['type' => 'color', 'name' => 'Putih',       'extra_price' => 0],
            ['type' => 'color', 'name' => 'Biru',        'extra_price' => 0],
            ['type' => 'color', 'name' => 'Ungu',        'extra_price' => 0],
            ['type' => 'color', 'name' => 'Cokelat',     'extra_price' => 0],
            ['type' => 'color', 'name' => 'Kuning',      'extra_price' => 0],
            ['type' => 'color', 'name' => 'Merah Gelap', 'extra_price' => 0],

            ['type' => 'size', 'name' => 'Kecil',        'extra_price' => 0],
            ['type' => 'size', 'name' => 'Sedang',       'extra_price' => 30000],
            ['type' => 'size', 'name' => 'Besar',        'extra_price' => 40000],
            ['type' => 'size', 'name' => 'Ekstra Besar', 'extra_price' => 50000],

            ['type' => 'paper', 'name' => 'Kertas Kraft', 'extra_price' => 0],
            ['type' => 'paper', 'name' => 'Metalik',      'extra_price' => 5000],

            ['type' => 'ribbon', 'name' => 'Satin Pink',    'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Satin Hitam',   'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Satin Cokelat', 'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Satin Merah',   'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Satin Putih',   'extra_price' => 0],
            ['type' => 'ribbon', 'name' => 'Satin Emas',    'extra_price' => 0],

            ['type' => 'extra', 'name' => 'Kartu Ucapan',  'extra_price' => 2000],
            ['type' => 'extra', 'name' => 'Boneka Wisuda', 'extra_price' => 2000],
            ['type' => 'extra', 'name' => 'Boneka Kecil',  'extra_price' => 2000],
        ];

        $keep = [];
        foreach ($options as $option) {
            CustomOption::updateOrCreate(
                [$col => $option['type'], 'name' => $option['name']],
                ['extra_price' => $option['extra_price'], 'is_active' => true]
            );
            $keep[] = $option['type'] . '|' . $option['name'];
        }

        // nonaktifkan pilihan lama yang tidak ada di daftar
        CustomOption::all()
            ->reject(fn ($o) => in_array($o->{$col} . '|' . $o->name, $keep, true))
            ->each(fn ($o) => $o->update(['is_active' => false]));
    }
}