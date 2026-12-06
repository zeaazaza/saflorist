<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\CustomOption;
use App\Models\Material;
use App\Models\Package;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CatalogSeeder::class,
        ]);

        // 1. Akun Pengguna
        User::updateOrCreate(
            ['email' => 'admin@saflorist.test'],
            [
                'name'     => 'Admin Saflorist',
                'phone'    => '081234567890',
                'address'  => 'Kediri, Jawa Timur',
                'role'     => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'tokdalang@saflorist.test'],
            [
                'name'     => 'Tok Dalang',
                'phone'    => '081111111111',
                'address'  => 'Jl. Mawar No. 1, Kediri',
                'role'     => 'pelanggan',
                'password' => Hash::make('password123'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'emly@saflorist.test'],
            [
                'name'     => 'Emly',
                'phone'    => '082222222222',
                'address'  => 'Jl. Melati No. 2, Kediri',
                'role'     => 'pelanggan',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Pengaturan Toko
        DB::table('settings')->updateOrInsert(['key' => 'wa_number'], ['value' => '081234567890']);
        DB::table('settings')->updateOrInsert(['key' => 'store_address'], ['value' => 'Kediri, Jawa Timur']);
        DB::table('settings')->updateOrInsert(['key' => 'open_hours'], ['value' => '08.00 - 20.00 WIB']);

        // 3. Enam Kategori Sesuai PRD
        $categoryData = [
            ['name' => 'Fresh Flower',       'icon' => 'flower1'],
            ['name' => 'Bouquet Artificial', 'icon' => 'flower2'],
            ['name' => 'Bunga Kawat Bulu',   'icon' => 'stars'],
            ['name' => 'Bunga Pita Satin',   'icon' => 'ribbon'],
            ['name' => 'Bloom Box',          'icon' => 'box2-heart'],
            ['name' => 'Gift Box',           'icon' => 'gift'],
        ];

        $categories = [];
        foreach ($categoryData as $cat) {
            $slug = Str::slug($cat['name']);
            $categories[$slug] = Category::updateOrCreate(
                ['slug' => $slug],
                ['name' => $cat['name'], 'icon' => $cat['icon']]
            );
        }

        // 4. Produk Katalog Mitra Saflorist
        $products = [
            [
                'category'    => 'fresh-flower',
                'name'        => 'Rona Raya Bouquet',
                'price_start' => 135000,
                'is_ready'    => true,
                'sold_count'  => 24,
                'description' => 'Rangkaian mawar segar merah dan baby breath dengan wrapping cellophane premium.',
            ],
            [
                'category'    => 'fresh-flower',
                'name'        => 'Thumbellina Pastel',
                'price_start' => 95000,
                'is_ready'    => true,
                'sold_count'  => 31,
                'description' => 'Buket bunga segar bernuansa pink pastel lembut cocok untuk wisuda dan ulang tahun.',
            ],
            [
                'category'    => 'bouquet-artificial',
                'name'        => 'Aurelia Eternal Bloom',
                'price_start' => 85000,
                'is_ready'    => true,
                'sold_count'  => 18,
                'description' => 'Buket bunga artificial tahan lama dengan perpaduan warna champagne dan dusty pink.',
            ],
            [
                'category'    => 'bunga-kawat-bulu',
                'name'        => 'Pipe Cleaner Daisy Pop',
                'price_start' => 55000,
                'is_ready'    => true,
                'sold_count'  => 40,
                'description' => 'Buket bunga daisy buatan tangan dari kawat bulu lembut warna cerah.',
            ],
            [
                'category'    => 'bunga-pita-satin',
                'name'        => 'Satin Rose Royal',
                'price_start' => 75000,
                'is_ready'    => false,
                'sold_count'  => 29,
                'description' => 'Buket mawar lilitan pita satin berkilau dengan pilihan warna elegan.',
            ],
            [
                'category'    => 'bloom-box',
                'name'        => 'Velvet Rose Bloom Box',
                'price_start' => 165000,
                'is_ready'    => false,
                'sold_count'  => 12,
                'description' => 'Rangkaian bunga segar dalam kotak bulat eksklusif lengkap dengan kartu ucapan.',
            ],
            [
                'category'    => 'gift-box',
                'name'        => 'Sweet Moment Gift Box',
                'price_start' => 120000,
                'is_ready'    => true,
                'sold_count'  => 15,
                'description' => 'Paket kado berisi mini buket, cokelat, dan kartu ucapan personal.',
            ],
        ];

        foreach ($products as $p) {
            Product::updateOrCreate(
                ['slug' => Str::slug($p['name'])],
                [
                    'category_id' => $categories[$p['category']]->id,
                    'name'        => $p['name'],
                    'description' => $p['description'],
                    'price_start' => $p['price_start'],
                    'is_ready'    => $p['is_ready'],
                    'is_active'   => true,
                    'sold_count'  => $p['sold_count'],
                ]
            );
        }

        // 5. Paket Contoh Siap Pesan
        $packages = [
            [
                'name'        => 'Paket Wisuda Ceria (Mini)',
                'price'       => 65000,
                'flower_type' => 'Bouquet Artificial',
                'paper'       => 'Cellophane',
                'paper_color' => 'Cream Gold',
                'size'        => 'Mini',
                'description' => 'Paket hemat khusus wisuda dengan 5 tangkai bunga artificial dan kartu ucapan.',
            ],
            [
                'name'        => 'Paket Anniversary Rona Raya (Medium)',
                'price'       => 150000,
                'flower_type' => 'Fresh Flower',
                'paper'       => 'Korean Wrap',
                'paper_color' => 'Dusty Pink',
                'size'        => 'Medium',
                'description' => '10 tangkai mawar segar pilihan dengan baby breath dan pita satin.',
            ],
            [
                'name'        => 'Paket Spesial Satin Glamour (Large)',
                'price'       => 185000,
                'flower_type' => 'Bunga Lilitan Pita Satin',
                'paper'       => 'Cellophane',
                'paper_color' => 'Hitam Gold',
                'size'        => 'Large',
                'description' => '15 kuntum mawar pita satin premium dengan taburan glitter lembut.',
            ],
        ];

        foreach ($packages as $pkg) {
            Package::updateOrCreate(['name' => $pkg['name']], $pkg + ['is_active' => true]);
        }

        // 6. Opsi Buket Custom
        $options = [
            ['group' => 'flower_type', 'name' => 'Fresh Flower',             'extra_price' => 0],
            ['group' => 'flower_type', 'name' => 'Bouquet Artificial',       'extra_price' => 0],
            ['group' => 'flower_type', 'name' => 'Bunga Kawat Bulu',         'extra_price' => 0],
            ['group' => 'flower_type', 'name' => 'Bunga Lilitan Pita Satin', 'extra_price' => 0],
            ['group' => 'flower',      'name' => 'Mawar',                    'extra_price' => 0],
            ['group' => 'flower',      'name' => 'Lily',                     'extra_price' => 15000],
            ['group' => 'flower',      'name' => 'Matahari',                 'extra_price' => 10000],
            ['group' => 'color',       'name' => 'Merah',                    'extra_price' => 0],
            ['group' => 'color',       'name' => 'Soft Pink',                'extra_price' => 0],
            ['group' => 'color',       'name' => 'Putih',                    'extra_price' => 0],
            ['group' => 'satin_color', 'name' => 'Burgundy',                 'extra_price' => 0],
            ['group' => 'satin_color', 'name' => 'Dusty Rose',               'extra_price' => 0],
            ['group' => 'satin_color', 'name' => 'Champagne Gold',           'extra_price' => 0],
            ['group' => 'size',        'name' => 'Mini',                     'extra_price' => 0],
            ['group' => 'size',        'name' => 'Medium',                   'extra_price' => 35000],
            ['group' => 'size',        'name' => 'Large',                    'extra_price' => 75000],
            ['group' => 'paper',       'name' => 'Cellophane',               'extra_price' => 0],
            ['group' => 'paper',       'name' => 'Korean Wrap',              'extra_price' => 5000],
            ['group' => 'ribbon',      'name' => 'Pita Satin Polos',         'extra_price' => 0],
            ['group' => 'ribbon',      'name' => 'Pita Organza',             'extra_price' => 5000],
        ];

        foreach ($options as $opt) {
            CustomOption::updateOrCreate(
                ['group' => $opt['group'], 'name' => $opt['name']],
                ['extra_price' => $opt['extra_price'], 'is_active' => true]
            );
        }

        // 7. Bahan Baku Awal
        $materials = [
            ['name' => 'Mawar Merah Segar',   'unit' => 'tangkai', 'stock' => 60, 'min_stock' => 20],
            ['name' => 'Baby Breath',         'unit' => 'ikat',    'stock' => 15, 'min_stock' => 5],
            ['name' => 'Kertas Cellophane',   'unit' => 'lembar',  'stock' => 80, 'min_stock' => 25],
            ['name' => 'Pita Satin 2.5cm',    'unit' => 'roll',    'stock' => 12, 'min_stock' => 4],
            ['name' => 'Floral Foam / Oasis', 'unit' => 'pcs',     'stock' => 20, 'min_stock' => 6],
        ];

        foreach ($materials as $mat) {
            Material::updateOrCreate(['name' => $mat['name']], $mat);
        }
    }
}