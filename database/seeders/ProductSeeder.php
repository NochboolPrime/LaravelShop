<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\{Product,Category,Brand};

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $cat = Category::where('slug','futbolki')->first();
        $brand = Brand::where('slug','nike')->first();

        Product::create([
            'category_id' => $cat->id,
            'brand_id' => $brand->id,
            'name' => 'Футболка Nike Air',
            'slug' => 'futbolka-nike-air',
            'sku' => 'SKU-0001',
            'stock' => 100,
            'price' => 2990,
            'old_price' => 3490,
            'is_new' => true,
            'short_desc' => 'Лёгкая футболка',
            'long_desc' => 'Описание продукта...',
            'is_bestseller' => true,
            'is_sale' => true,
        ]);
    }
}
