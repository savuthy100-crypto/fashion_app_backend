<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Api\CartController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//category api
Route::apiResource('categories' ,CategoryController::class);
Route::get('/categories/{id}/products' ,[CategoryController::class , 'products']);

//product api
Route::apiResource('products', ProductController::class);

//productVariant
Route::get('/products/{productId}/variants',[ProductVariantController::class, 'index']);
Route::post('/products/{productId}/variants',[ProductVariantController::class, 'store']);
Route::put('/products/{productId}/variants/{variantId}',[ProductVariantController::class, 'update']);
Route::delete('/products/{productId}/variants/{variantId}',[ProductVariantController::class, 'destroy']);

//auth route
Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', [AuthController::class, 'me']);

    Route::post('/logout', [AuthController::class, 'logout']);

});


Route::middleware(['auth:sanctum'])->group(function () {

    // Admin Routes
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {

        Route::get('/dashboard', [
            AdminDashboardController::class,
            'index'
        ]);

        // Category, Product, Variant management
        // will be added here
    });

    // Customer Routes
    Route::middleware(['role:customer'])->prefix('customer')->group(function () {

        Route::get('/dashboard', [
            CustomerDashboardController::class,
            'index'
        ]);

        // Cart, Address, Checkout, Orders
        // will be added here
    });

});



Route::middleware([
    'auth:sanctum',
    'role:customer'
])->group(function () {

    Route::get('/cart', [CartController::class, 'index']);

    Route::post('/cart/items', [CartController::class, 'store']);

    Route::put('/cart/items/{id}', [CartController::class, 'update']);

    Route::delete('/cart/items/{id}', [CartController::class, 'destroy']);

    Route::delete('/cart', [CartController::class, 'clear']);

});