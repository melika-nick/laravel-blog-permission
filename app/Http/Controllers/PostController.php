<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(){
        auth()->user()->can('view post');
        $posts = Post::with('category', 'user')->get();
        return response()->json($posts);
    }
}
