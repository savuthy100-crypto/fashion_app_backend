<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductVariantController extends Controller
{
    //
    public function index(string $productId)
    {
        $product = Product::find($productId);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $product->variants,
        ], 200);
    }

    // Create variant
    public function store(Request $request, string $productId)
    {
        $product = Product::find($productId);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $validated = $request->validate([
            'size' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $exists = $product->variants()
            ->where('size', $validated['size'])
            ->where('color', $validated['color'])
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This variant already exists',
            ], 422);
        }

        $variant = $product->variants()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Variant created successfully',
            'data' => $variant,
        ], 201);
    }

    // Update variant
    public function update(
        Request $request,
        string $productId,
        string $variantId
    ) {
        $product = Product::find($productId);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $variant = $product->variants()->find($variantId);

        if (! $variant) {
            return response()->json([
                'success' => false,
                'message' => 'Variant not found',
            ], 404);
        }

        $validated = $request->validate([
            'size' => ['required', 'string', 'max:20'],
            'color' => ['required', 'string', 'max:50'],
            'stock' => ['required', 'integer', 'min:0'],
        ]);

        $exists = $product->variants()
            ->where('size', $validated['size'])
            ->where('color', $validated['color'])
            ->where('id', '!=', $variant->id)
            ->exists();

        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'This variant already exists',
            ], 422);
        }

        $variant->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Variant updated successfully',
            'data' => $variant,
        ], 200);
    }

    // Delete variant
    public function destroy(
        string $productId,
        string $variantId
    ) {
        $product = Product::find($productId);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $variant = $product->variants()->find($variantId);

        if (! $variant) {
            return response()->json([
                'success' => false,
                'message' => 'Variant not found',
            ], 404);
        }

        // Protect variants referenced by cart or order records
        if (
            $variant->cartItems()->exists() ||
            $variant->orderItems()->exists()
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete a variant used in cart or orders',
            ], 409);
        }

        $variant->delete();

        return response()->json([
            'success' => true,
            'message' => 'Variant deleted successfully',
        ], 200);
    }
}
