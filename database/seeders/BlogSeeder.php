<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        Blog::truncate();

        for ($i = 1; $i <= 6; $i++) {
            Blog::create([
                'title' => "Blog Post $i",
                'slug' => Str::slug("Blog Post $i"),
                'author' => "Author $i",
                'description' => "This is a short preview of blog post $i that talks about talent, tools, or Future Starr's mission.",
                'image' => "https://via.placeholder.com/800x400?text=Blog+$i",
                'status' => 'published',
            ]);
        }
    }
}