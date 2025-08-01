<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    //$posts = Post::where('user_id', auth()->id())->get();
    if (auth()->check()) {
        $posts = auth()->user()->PostRelation()->get();
    } else {
        $posts = collect(); // or redirect('/login');
    }
    $users = auth()->user();
    return view('test', ['posts' => $posts, 'users' => $users]);
});

Route::post('/register', [\App\Http\Controllers\UserController::class, 'register']);
Route::post('/logout', [\App\Http\Controllers\UserController::class, 'logout']);
Route::post('/login', [\App\Http\Controllers\UserController::class, 'login']);

Route::post('/create-post', [\App\Http\Controllers\PostController::class, 'createPost']);
Route::get('/edit-post/{post}', [\App\Http\Controllers\PostController::class, 'editPost']);
Route::put('/update-post/{post}', [\App\Http\Controllers\PostController::class, 'UpdatePost']);
Route::delete('/delete-post/{post}', [\App\Http\Controllers\PostController::class, 'deletePost']);

Route::get('/profile/{user}', [\App\Http\Controllers\ProfileController::class, 'profile']);
Route::put('/update-profile/{user}', [\App\Http\Controllers\ProfileController::class, 'updateProfile']);
