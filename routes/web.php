<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/posts'));

Route::resource('posts', PostController::class);
