<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $catalogData = [
            [
                'name' => 'Bouquet Bunga Pita Satin',
                'slug' => 'bouquet-bunga-pita-satin',
                'icon' => 'flower2',
                'products' => [
                    [
                        'name'       => 'Royal Gleam',
                        'price'      => 390000,
                        'image_file' => 'images/katalog/royal-gleam.jpg',
                        'is_ready'   => true,
                        'sold_count' => 14,
                    ],
                    [
                        'name'       => 'Satin Ruffle',
                        'price'      => 230000,
                        'image_file' => 'images/katalog/satin-ruffle.jpg',
                        'is_ready'   => true,
                        'sold_count' => 19,
                    ],
                    [
                        'name'       => 'Royal Red Bloom',
                        'price'      => 350000,
                        'image_file' => 'images/katalog/royal-red-bloom.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 11,
                    ],
                ],
            ],
            [
                'name' => 'Artificial Flower Bouquet',
                'slug' => 'artificial-flower-bouquet',
                'icon' => 'flower1',
                'products' => [
                    [
                        'name'       => 'Aurielle',
                        'price'      => 200000,
                        'image_file' => 'images/katalog/aurielle.jpg',
                        'is_ready'   => true,
                        'sold_count' => 22,
                    ],
                    [
                        'name'       => 'Floral Confetti',
                        'price'      => 300000,
                        'image_file' => 'images/katalog/floral-confetti.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 9,
                    ],
                    [
                        'name'       => 'Sun Flower Bouquet',
                        'price'      => 125000,
                        'image_file' => 'images/katalog/sun-flower-bouquet.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 27,
                    ],
                ],
            ],
            [
                'name' => 'Flower Bag & Bloom Box',
                'slug' => 'flower-bag-bloom-box',
                'icon' => 'box2-heart',
                'products' => [
                    [
                        'name'       => 'Bloom Box',
                        'price'      => 125000,
                        'image_file' => 'images/katalog/bloom-box.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 16,
                    ],
                    [
                        'name'       => 'Flower Box Pelantikan',
                        'price'      => 250000,
                        'image_file' => 'images/katalog/flower-box-pelantikan.jpg',
                        'is_ready'   => true,
                        'sold_count' => 8,
                    ],
                    [
                        'name'       => 'Teddy Bloom Bag',
                        'price'      => 350000,
                        'image_file' => 'images/katalog/teddy-bloom-bag.jpeg',
                        'is_ready'   => false,
                        'sold_count' => 6,
                    ],
                ],
            ],
            [
                'name' => 'Doll Bouquet',
                'slug' => 'doll-bouquet',
                'icon' => 'heart',
                'products' => [
                    [
                        'name'       => "Bear Fleur d'Amour",
                        'price'      => 500000,
                        'image_file' => 'images/katalog/bear-fleur-damour.jpeg',
                        'is_ready'   => false,
                        'sold_count' => 5,
                    ],
                    [
                        'name'       => 'Teddy Bloom',
                        'price'      => 155000,
                        'image_file' => 'images/katalog/teddy-bloom.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 18,
                    ],
                    [
                        'name'       => 'Misty Bloom',
                        'price'      => 95000,
                        'image_file' => 'images/katalog/misty-bloom.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 24,
                    ],
                ],
            ],
            [
                'name' => 'Graduation',
                'slug' => 'graduation',
                'icon' => 'award',
                'products' => [
                    [
                        'name'       => 'Simple Graduation',
                        'price'      => 70000,
                        'image_file' => 'images/katalog/simple-graduation.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 35,
                    ],
                    [
                        'name'       => 'Graduation Royale',
                        'price'      => 140000,
                        'image_file' => 'images/katalog/graduation-royale.jpg',
                        'is_ready'   => true,
                        'sold_count' => 15,
                    ],
                    [
                        'name'       => 'Pinky Graduation',
                        'price'      => 120000,
                        'image_file' => 'images/katalog/pinky-graduation.jpg',
                        'is_ready'   => true,
                        'sold_count' => 21,
                    ],
                ],
            ],
            [
                'name' => 'Money Bouquet',
                'slug' => 'money-bouquet',
                'icon' => 'cash-stack',
                'products' => [
                    [
                        'name'       => 'Satin Single Rich',
                        'price'      => 160000,
                        'image_file' => 'images/katalog/satin-single-rich.jpg',
                        'is_ready'   => true,
                        'sold_count' => 13,
                    ],
                    [
                        'name'       => 'Crimson Treasure',
                        'price'      => 310000,
                        'image_file' => 'images/katalog/crimson-treasure.jpeg',
                        'is_ready'   => true,
                        'sold_count' => 7,
                    ],
                    [
                        'name'       => 'Green Wealth Bloom',
                        'price'      => 95000,
                        'image_file' => 'images/katalog/green-wealth-bloom.jpg',
                        'is_ready'   => true,
                        'sold_count' => 20,
                    ],
                ],
            ],
            [
                'name' => 'Bouquet Snack & Snack Tart',
                'slug' => 'bouquet-snack-snack-tart',
                'icon' => 'gift',
                'products' => [
                    [
                        'name'       => 'Large Snack Mix',
                        'price'      => 155000,
                        'image_file' => 'images/katalog/large-snack-mix.jpg',
                        'is_ready'   => true,
                        'sold_count' => 17,
                    ],
                    [
                        'name'       => 'Snack Tart',
                        'price'      => 155000,
                        'image_file' => 'images/katalog/snack-tart.jpg',
                        'is_ready'   => true,
                        'sold_count' => 12,
                    ],
                    [
                        'name'       => 'Milky Way Bouquet',
                        'price'      => 100000,
                        'image_file' => 'images/katalog/milky-way-bouquet.jpg',
                        'is_ready'   => true,
                        'sold_count' => 25,
                    ],
                ],
            ],
        ];

        $catTable = (new Category())->getTable();
        $prodTable = (new Product())->getTable();

        foreach ($catalogData as $catItem) {
            $catAttributes = ['name' => $catItem['name']];
            if (Schema::hasColumn($catTable, 'icon')) {
                $catAttributes['icon'] = $catItem['icon'];
            }

            $category = Category::updateOrCreate(
                Schema::hasColumn($catTable, 'slug')
                    ? ['slug' => $catItem['slug']]
                    : ['name' => $catItem['name']],
                $catAttributes
            );

            foreach ($catItem['products'] as $prod) {
                $prodAttributes = [
                    'category_id' => $category->id,
                ];

                if (Schema::hasColumn($prodTable, 'slug')) {
                    $prodAttributes['slug'] = Str::slug($prod['name']);
                }
                if (Schema::hasColumn($prodTable, 'price_start')) {
                    $prodAttributes['price_start'] = $prod['price'];
                }
                if (Schema::hasColumn($prodTable, 'price')) {
                    $prodAttributes['price'] = $prod['price'];
                }
                if (Schema::hasColumn($prodTable, 'image')) {
                    $prodAttributes['image'] = $prod['image_file'];
                }
                if (Schema::hasColumn($prodTable, 'image_path')) {
                    $prodAttributes['image_path'] = $prod['image_file'];
                }
                if (Schema::hasColumn($prodTable, 'is_ready')) {
                    $prodAttributes['is_ready'] = $prod['is_ready'];
                }
                if (Schema::hasColumn($prodTable, 'sold_count')) {
                    $prodAttributes['sold_count'] = $prod['sold_count'];
                }

                Product::updateOrCreate(
                    ['name' => $prod['name']],
                    $prodAttributes
                );
            }
        }
    }
}