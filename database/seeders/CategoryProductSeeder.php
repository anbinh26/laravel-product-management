<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
   public function run()
{
    // Tạo danh mục mẫu
    $cat1 = \App\Models\Category::create(['name' => 'Điện thoại']);
    $cat2 = \App\Models\Category::create(['name' => 'Laptop']);

    // Tạo sản phẩm mẫu
    \App\Models\Product::create([
        'name' => 'iPhone 15',
        'price' => 20000000,
        'quantity' => 10,
        'category_id' => $cat1->id,
        'image' => null
    ]);

    \App\Models\Product::create([
        'name' => 'Macbook M3',
        'price' => 35000000,
        'quantity' => 5,
        'category_id' => $cat2->id,
        'image' => null
    ]);
}
}
