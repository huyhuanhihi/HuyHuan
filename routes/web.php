<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('category.index');
});

Route::resource('category', CategoryController::class);
Route::resource('product', ProductController::class);

Route::fallback(function () {
    return view('errors.404');
})->name('errors.404');
