<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    //
    public function index(){
        $products = Product::with([
            'category',
            'variants'
        ])
        ->where('is_active' ,true)
        ->latest()
        ->get();

        return response()->json(
            [
                'success'=>true,
                'data'=>$products
            ],200
        );
    }

    public function show(string $id){
        $product = Product::with([
            'category',
            'variants',
        ])
        ->where('is_active',true)
        ->find($id);

        if(!$product){
            return Response()->json(
                [
                    'success' => false,
                    'message' => 'Product not found.'
                ],404
            );
        }

        return response()->json([
            'success'=>true,
            'message'=>$product
        ],200
        );
    }
}
