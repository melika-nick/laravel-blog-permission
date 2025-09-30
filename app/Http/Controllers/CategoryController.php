<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
        $categories = Category::all();
        return response()->json($categories);
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required|string|max:255',
        ]);

        $category = Category::create($request->only('name'));

        return response()->json($category,201);
    }

    public function show(Category $category){
        return response()->json($category);
    }
}
