<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;
use App\Models\Category;



Route::get('/', function () {
    $totalProducts = Product::count();
    $totalCategories = Category::count();
    
    $latestProducts = Product::with('category')->latest()->take(5)->get();
    
    return view('dashboard', compact('totalProducts', 'totalCategories', 'latestProducts'));
})->name('dashboard');


Route::resource('products', ProductController::class);
