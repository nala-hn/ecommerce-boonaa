<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryPakaianWanita = Category::where('name', 'Pakaian Wanita')->first();
        $categoryAksesoris = Category::where('name', 'Aksesoris')->first();
        $categorySepatu = Category::where('name', 'Sepatu')->first();

        if ($categoryPakaianWanita) {
            $product1 = Product::create([
                'category_id' => $categoryPakaianWanita->id,
                'name' => 'Boonaa Oneida Cardi Knit Rajut Sweater',
                'description' => 'Sweater rajut nyaman dengan desain modern.',
                'price' => 120000.00,
            ]);
            ProductImage::create([
                'product_id' => $product1->id,
                'path' => '/storage/products/default_sweater_blue.jpg',
                'color' => 'biru',
                'stock' => 10,
            ]);

            $product2 = Product::create([
                'category_id' => $categoryPakaianWanita->id,
                'name' => 'Boonaa Verga Vest Basic Casual Atasan',
                'description' => 'Vest basic casual yang cocok untuk gaya sehari-hari.',
                'price' => 90000.00,
            ]);
            ProductImage::create([
                'product_id' => $product2->id,
                'path' => '/storage/products/default_vest_grey.jpg',
                'color' => 'abu-abu',
                'stock' => 5,
            ]);

            $product3 = Product::create([
                'category_id' => $categoryPakaianWanita->id,
                'name' => 'Boonaa Zianna Blouse Basic Casual',
                'description' => 'Blouse casual dengan bahan lembut dan nyaman.',
                'price' => 135000.00,
            ]);
            ProductImage::create([
                'product_id' => $product3->id,
                'path' => '/storage/products/default_blouse_white.jpg',
                'color' => 'putih',
                'stock' => 0,
            ]);
        }

        if ($categoryAksesoris) {
            $product4 = Product::create([
                'category_id' => $categoryAksesoris->id,
                'name' => 'Tas Selempang Kulit',
                'description' => 'Tas selempang kulit asli dengan desain elegan.',
                'price' => 250000.00,
            ]);
            ProductImage::create([
                'product_id' => $product4->id,
                'path' => '/storage/products/default_bag_brown.jpg',
                'color' => 'coklat',
                'stock' => 8,
            ]);
        }

        if ($categorySepatu) {
            $product5 = Product::create([
                'category_id' => $categorySepatu->id,
                'name' => 'Sneakers Casual Pria',
                'description' => 'Sneakers nyaman untuk aktivitas sehari-hari.',
                'price' => 300000.00,
            ]);
            ProductImage::create([
                'product_id' => $product5->id,
                'path' => '/storage/products/default_sneakers_black.jpg',
                'color' => 'hitam',
                'stock' => 15,
            ]);
        }
    }
}
