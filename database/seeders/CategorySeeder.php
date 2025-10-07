<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $root = Category::create(['name' => 'Одежда', 'slug' => 'odezhda']);
        Category::create(['name' => 'Футболки', 'slug' => 'futbolki', 'parent_id' => $root->id]);
        Category::create(['name' => 'Кроссовки', 'slug' => 'krossovki', 'parent_id' => $root->id]);
    }
}
