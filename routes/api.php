<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Jobs\SendWelcomeEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::post('register', [AuthController::class,'register']);
Route::post('login', [AuthController::class,'login']);
Route::post('logout', [AuthController::class,'logout'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('categories', CategoryController::class)->middleware('role:admin|editor');
});

Route::get('posts', [PostController::class, 'index'])->middleware(['auth:sanctum','role:admin|editor|viewer']);
Route::get('posts/{post}', [PostController::class, 'show'])->middleware(['auth:sanctum','role:admin|editor|viewer']);
Route::post('posts', [PostController::class, 'store'])->middleware(['auth:sanctum','role:admin|editor']);
Route::put('posts/{post}', [PostController::class, 'update'])->middleware(['auth:sanctum','role:admin|editor']);
Route::delete('posts/{post}', [PostController::class, 'destroy'])->middleware(['auth:sanctum','role:admin|editor']);

Route::get('/test-job/{id}', function ($id) {
    $user = User::findOrFail($id);

    SendWelcomeEmail::dispatch($user);

    return response()->json([
        'message' => "job added for user {$user->name}"
    ]);
});

