<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function index(): View
    {
        $posts = Post::latest()->orderByDesc('id')->paginate(12)->onEachSide(1);

        return view('posts.index', compact('posts'));
    }
}
