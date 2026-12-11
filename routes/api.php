<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

//category api
Route::apiResource('categories' ,CategoryController::class);
Route::get('/categories/{id}/products' ,[CategoryController::class , 'products']);

//product api
Route::get('/products' ,[ProductController::class ,'index']);

Route::get('/products/{id}' ,[ProductController::class ,'show']);