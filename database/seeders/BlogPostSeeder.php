<?php 
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BlogPost;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        BlogPost::create([
            'title' => 'Запуск магазина',
            'slug' => 'launch',
            'excerpt' => 'Мы запустились!',
            'content' => 'Подробности запуска...',
            'is_published' => true,
        ]);
    }
}
