<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $missingPosts = 1000 - Post::count();

        if ($missingPosts > 0) {
            Post::factory($missingPosts)->create();
        }
    }
}
