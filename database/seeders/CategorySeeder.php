<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Category::create(['name' => 'Pakaian Wanita', 'description' => 'Berbagai macam pakaian untuk wanita.']);
        Category::create(['name' => 'Aksesoris', 'description' => 'Aksesoris fashion seperti tas dan perhiasan.']);
        Category::create(['name' => 'Sepatu', 'description' => 'Koleksi sepatu dan sandal.']);
        Category::create(['name' => 'Pakaian Pria', 'description' => 'Berbagai macam pakaian untuk pria.']);
    }
}
