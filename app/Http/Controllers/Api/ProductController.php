<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{

    //get product detail
    public function show(string $id)
    {
        $product = Product::with([
            'category',
            'variants'
        ])->find($id);

        $product->each(function ($product) {
            $product->image_url = $product->image
                ? asset('storage/' . $product->image)
                : null;
        });

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product,
        ], 200);
    }

    //get all products
    public function index()
    {
        $products = Product::with([
            'category',
            'variants'
        ])
        ->latest()
        ->get();

        $products->each(function ($product) {
            $product->image_url = $product->image
                ? asset('storage/' . $product->image)
                : null;
        });
        return response()->json([
            'success' => true,
            'data' => $products,
        ], 200);
    }

    //create product 
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => [
                'required',
                'exists:tb_categories,id'
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')
                ->store('products', 'public');
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product,
            'image_url' => $product->image
                ? asset('storage/' . $product->image)
                : null,
        ], 201);
    }


    //update product
    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $validated = $request->validate([
            'category_id' => [
                'required',
                'exists:tb_categories,id'
            ],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048'
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {

        // Delete old image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // Upload new image
        $validated['image'] = $request->file('image')
            ->store('products', 'public');
        }

        $product->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product,
        ], 200);
    }

    //delete product
    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        if ($product->variants()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete product with existing variants',
            ], 409);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ], 200);
    }
}
