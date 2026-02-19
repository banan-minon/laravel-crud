<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
class PostViewController extends Controller
{
    public function show(Post $post)
    {
        $post->load('tags');
        return view('posts.show', compact('post'));
    }
}
