<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $posts = [
            ['title' => 'Getting started with Laravel and Vue', 'body' => 'This blog pairs a Laravel 8 API with a Vue 2 frontend. Posts are served from /api/posts and rendered by a single-page Vue component.'],
            ['title' => 'Building a REST API with Laravel', 'body' => 'The PostController exposes index, store, show, update and destroy endpoints with request validation and automatic unique slugs.'],
            ['title' => 'Why seed data matters in demos', 'body' => 'Seeded sample posts make the project runnable and reviewable immediately after migrate --seed, without manual data entry.'],
        ];

        foreach ($posts as $post) {
            Post::firstOrCreate(['title' => $post['title']], $post + [
                'excerpt' => $post['body'],
                'published_at' => now(),
            ]);
        }
    }
}
