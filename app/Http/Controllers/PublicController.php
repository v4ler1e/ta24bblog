<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest()->orderByDesc('id')->get();

        return view('posts.index', compact('posts'));
    }
}
