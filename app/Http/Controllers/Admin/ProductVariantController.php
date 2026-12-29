<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:120'],
            'product_id' => ['nullable', 'integer', 'exists:tb_products,id'],
        ]);

        $variants = ProductVariant::query()
            ->with(['product.category'])
            ->when(
                $filters['product_id'] ?? null,
                fn ($query, $productId) => $query->where('product_id', $productId)
            )
            ->when($filters['search'] ?? null, function ($query, $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('size', 'like', '%'.$search.'%')
                        ->orWhere('color', 'like', '%'.$search.'%')
                        ->orWhereHas('product', fn ($productQuery) => $productQuery
                            ->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('product_id')
            ->orderBy('size')
            ->orderBy('color')
            ->paginate(15)
            ->withQueryString();

        return view('admin.variants.index', [
            'variants' => $variants,
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
            'selectedProductId' => $filters['product_id'] ?? null,
        ]);
    }
}
