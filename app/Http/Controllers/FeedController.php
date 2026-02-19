<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
class FeedController extends Controller
{
    public function index()
    {
        $posts = Post::with('tags')->latest()->paginate(5);
        return view('feed.index', compact('posts'));
    }
}
