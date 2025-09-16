<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $examples = [
            [
                'title' => 'Portfolio Website',
                'description' => 'A personal portfolio built with Laravel and Tailwind CSS.',
                'image' => '/images/portfolio.png',
                'url' => 'https://github.com/pbarnaja/portfolio',
                'category' => 'Web',
                'tags' => ['Laravel','Tailwind'],
                'published_at' => now(),
            ],
            [
                'title' => 'E-commerce API',
                'description' => 'Backend API for an e-commerce app built with Laravel.',
                'image' => '/images/ecommerce.png',
                'url' => 'https://github.com/pbarnaja/ecommerce-api',
                'category' => 'API',
                'tags' => ['Laravel','API'],
                'published_at' => now(),
            ],
        ];

        foreach ($examples as $ex) {
            Project::create(array_merge($ex, ['slug' => Str::slug($ex['title'])]));
        }
    }
}
