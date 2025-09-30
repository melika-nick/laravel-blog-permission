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
    public function store(Request $request)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'category_id'=>'required|exists:categories,id'
        ]);

        $post = Post::create([
            'title'=>$request->title,
            'content'=>$request->content,
            'category_id'=>$request->category_id,
            'user_id'=>$request->user()->id
        ]);

        return response()->json($post,201);
    }

    public function show(Post $post)
    {
        return $post->load('user','category');
    }

    public function update(Request $request, Post $post)
    {
        $request->validate([
            'title'=>'required|string|max:255',
            'content'=>'required|string',
            'category_id'=>'required|exists:categories,id'
        ]);

        $post->update($request->only('title','content','category_id'));

        return response()->json($post);
    }

    public function destroy(Post $post)
    {
        $post->delete();
        return response()->json([
            'message'=>'Post deleted successfully'
        ]);
    }
}
