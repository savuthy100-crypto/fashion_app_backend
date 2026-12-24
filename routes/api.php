<?php

use App\Http\Controllers\Api\AddressController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductVariantController;
use App\Http\Controllers\Api\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\AdminOrderController;
use App\Http\Controllers\Api\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//category api
Route::apiResource('categories', CategoryController::class);
Route::get('/categories/{id}/products', [CategoryController::class, 'products']);

//product api
Route::apiResource('products', ProductController::class);

//productVariant
Route::get('/products/{productId}/variants', [ProductVariantController::class, 'index']);
Route::post('/products/{productId}/variants', [ProductVariantController::class, 'store']);
Route::put('/products/{productId}/variants/{variantId}', [ProductVariantController::class, 'update']);
Route::delete('/products/{productId}/variants/{variantId}', [ProductVariantController::class, 'destroy']);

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
        Route::get('/dashboard', [AdminDashboardController::class,'index']);
        // Category, Product, Variant management
        // will be added here
    });

    // Customer Routes
    Route::middleware(['role:customer'])->prefix('customer')->group(function () {
        Route::get('/dashboard', [CustomerDashboardController::class,'index']);
        // Cart, Address, Checkout, Orders
        // will be added here
    });
});


// cart route
Route::middleware(['auth:sanctum','role:customer'])->group(function () {
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart/items', [CartController::class, 'store']);
    Route::put('/cart/items/{id}', [CartController::class, 'update']);
    Route::delete('/cart/items/{id}', [CartController::class, 'destroy']);
    Route::delete('/cart', [CartController::class, 'clear']);
});

//address route
Route::middleware(['auth:sanctum','role:customer'])->group(function () {
    Route::get('/addresses', [AddressController::class, 'index']);
    Route::post('/addresses', [AddressController::class, 'store']);
    Route::get('/addresses/{id}', [AddressController::class,'show']);
    Route::put('/addresses/{id}', [AddressController::class,'update']);
    Route::delete('/addresses/{id}', [AddressController::class,'destroy']);
    Route::patch('/addresses/{id}/default', [AddressController::class,'setDefault']);
});

// checkout route
Route::middleware(['auth:sanctum','role:customer'])->group(function (){
    //checkout route
    Route::post('/checkout' ,[CheckoutController::class ,'store']);
    //customer's orders
    Route::get('/orders', [OrderController::class,'index']);
    Route::get('/orders/{id}',[OrderController::class ,'show']);
});


Route::middleware(['auth:sanctum','role:admin'])->prefix('admin')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class,'index']);
    // Order Management
    Route::get('/orders', [AdminOrderController::class,'index']);
    Route::get('/orders/{id}', [AdminOrderController::class,'show']);
    Route::patch('/orders/{id}/status', [AdminOrderController::class,'updateStatus']);
});