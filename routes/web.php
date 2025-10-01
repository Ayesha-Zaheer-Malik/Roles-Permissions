<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
Route::get('/loginform',[PostController::class,'loginform'])->name('loginform');
Route::post('/login',[PostController::class,'login'])->name('login');
Route::get('/index', [PostController::class, 'index'])->name('index');
Route::get('/create', [PostController::class, 'create'])->name('create');
Route::post('/store',[PostController::class,'store'])->name('store');
Route::delete('/users/{id}', [PostController::class, 'destroy'])->name('users.destroy');

Route::get('/manage',[PostController::class,'manage'])->name('manage');


Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit');
Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update');

Route::get('/posts/{id}', [PostController::class, 'view'])->name('posts.show');


