<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProductController extends Controller
{
    public function show(string $id)
    {
        $product = Product::query()
            ->where('is_active', true)
            ->with(['category', 'variants'])
            ->find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $product->image_url = $product->image
            ? asset('storage/'.$product->image)
            : null;

        return response()->json([
            'success' => true,
            'data' => $product,
        ]);
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $products = Product::query()
            ->where('is_active', true)
            ->with(['category', 'variants'])
            ->latest()
            ->paginate($validated['per_page'] ?? 20);

        $products->getCollection()->each(function (Product $product): void {
            $product->image_url = $product->image
                ? asset('storage/'.$product->image)
                : null;
        });

        return response()->json([
            'success' => true,
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
                'next_page_url' => $products->nextPageUrl(),
                'previous_page_url' => $products->previousPageUrl(),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:tb_categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store product image.');
            }

            $validated['image'] = $imagePath;
        }

        $product = Product::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully',
            'data' => $product,
            'image_url' => $product->image
                ? asset('storage/'.$product->image)
                : null,
        ], 201);
    }

    public function update(Request $request, string $id)
    {
        $product = Product::find($id);

        if (! $product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        $presenceRules = $request->isMethod('PUT')
            ? ['required']
            : ['sometimes', 'required'];

        $validated = $request->validate([
            'category_id' => [...$presenceRules, 'exists:tb_categories,id'],
            'name' => [...$presenceRules, 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'price' => [...$presenceRules, 'numeric', 'min:0'],
            'image' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $previousImage = $product->image;
        $imageWasCleared = array_key_exists('image', $validated)
            && $validated['image'] === null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');

            if ($imagePath === false) {
                throw new RuntimeException('Unable to store product image.');
            }

            $validated['image'] = $imagePath;
            $imageWasCleared = false;
        }

        $product->update($validated);

        if ($previousImage && ($request->hasFile('image') || $imageWasCleared)) {
            $this->deleteImageIfPresent($previousImage);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'data' => $product->fresh(),
        ]);
    }

    public function destroy(string $id)
    {
        $product = Product::find($id);

        if (! $product) {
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

        $imagePath = $product->image;
        $product->delete();

        if ($imagePath) {
            $this->deleteImageIfPresent($imagePath);
        }

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
        ]);
    }

    private function deleteImageIfPresent(string $imagePath): void
    {
        $disk = Storage::disk('public');

        if ($disk->exists($imagePath) && ! $disk->delete($imagePath)) {
            throw new RuntimeException('Unable to delete product image.');
        }
    }
}
