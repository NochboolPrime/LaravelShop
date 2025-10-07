<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    public function run(): void
    {
        Page::create(['title' => 'О компании','slug' => 'about','content' => 'Текст страницы...']);
        Page::create(['title' => 'Контакты','slug' => 'contacts','content' => 'Как нас найти...']);
    }
}
