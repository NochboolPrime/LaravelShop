<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Brand;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        Brand::create(['name' => 'Nike','slug' => 'nike','is_popular' => true]);
        Brand::create(['name' => 'Adidas','slug' => 'adidas','is_popular' => true]);
        Brand::create(['name' => 'Puma','slug' => 'puma']);
    }
}
