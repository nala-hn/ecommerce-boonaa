<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;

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
            Product::create([
                'category_id' => $categoryPakaianWanita->id,
                'name' => 'Oclo Oneida Cardi Knit Rajut Sweater',
                'description' => 'Sweater rajut nyaman dengan desain modern.',
                'price' => 120000.00,
                'stock' => 10,
            ]);
            Product::create([
                'category_id' => $categoryPakaianWanita->id,
                'name' => 'Oclo Verga Vest Basic Casual Atasan',
                'description' => 'Vest basic casual yang cocok untuk gaya sehari-hari.',
                'price' => 90000.00,
                'stock' => 5,
            ]);
            Product::create([
                'category_id' => $categoryPakaianWanita->id,
                'name' => 'Oclo Zianna Blouse Basic Casual',
                'description' => 'Blouse casual dengan bahan lembut dan nyaman.',
                'price' => 135000.00,
                'stock' => 0,
            ]);
        }

        if ($categoryAksesoris) {
            Product::create([
                'category_id' => $categoryAksesoris->id,
                'name' => 'Tas Selempang Kulit',
                'description' => 'Tas selempang kulit asli dengan desain elegan.',
                'price' => 250000.00,
                'stock' => 8,
            ]);
        }

        if ($categorySepatu) {
            Product::create([
                'category_id' => $categorySepatu->id,
                'name' => 'Sneakers Casual Pria',
                'description' => 'Sneakers nyaman untuk aktivitas sehari-hari.',
                'price' => 300000.00,
                'stock' => 15,
            ]);
        }
    }
}
