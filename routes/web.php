<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Products;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/products', [Products::class, 'index']);