<?php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
Route::middleware('auth')->group(fn () => Route::resource('products', ProductController::class)->except('show'));
