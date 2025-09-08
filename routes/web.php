<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;

Route::get('/', function () {
    return view('home');
});

Route::get('/produk', function () {
    return view('excell');
});

Route::get('/home', [PostController::class, 'index']);

?>