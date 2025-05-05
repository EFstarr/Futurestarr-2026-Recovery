<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BlogContentsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('blog_contents')->insert([
            [
                'title' => 'Welcome to FutureStarr',
                'content' => 'This is the first blog post on FutureStarr platform.',
                'blog_status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'How to Use Our Platform',
                'content' => 'Here’s a guide on using the FutureStarr tools...',
                'blog_status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Updates Coming Soon',
                'content' => 'We’re launching new features very soon!',
                'blog_status' => '1',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
