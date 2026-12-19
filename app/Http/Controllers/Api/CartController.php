<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    //get cart
    public function index(Request $request)
    {
        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        $cart->load([
            'items.variant.product'
        ]);

        $subtotal = $cart->items->sum(function ($item) {
            return $item->variant->product->price
                * $item->quantity;
        });

        return response()->json([
            'success' => true,
            'data' => $cart,
            'subtotal' => $subtotal,
        ]);
    }

    //Add to cart
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_variant_id' => [
                'required',
                'exists:tb_product_variants,id'
            ],
            'quantity' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        $cart = Cart::firstOrCreate([
            'user_id' => $request->user()->id,
        ]);

        return DB::transaction(function () use (
            $validated,
            $cart
        ) {

            $variant = ProductVariant::where(
                'id',
                $validated['product_variant_id']
            )->lockForUpdate()->firstOrFail();

            if ($variant->stock < 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is out of stock',
                ], 422);
            }

            $item = CartItem::where('cart_id', $cart->id)
                ->where(
                    'product_variant_id',
                    $variant->id
                )
                ->first();

            $newQuantity = (
                $item?->quantity ?? 0
            ) + $validated['quantity'];

            if ($newQuantity > $variant->stock) {
                return response()->json([
                    'success' => false,
                    'message' => 'Not enough stock',
                    'available_stock' => $variant->stock,
                ], 422);
            }

            if ($item) {
                $item->update([
                    'quantity' => $newQuantity,
                ]);
            } else {
                $item = CartItem::create([
                    'cart_id' => $cart->id,
                    'product_variant_id' => $variant->id,
                    'quantity' => $validated['quantity'],
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to cart',
                'data' => $item,
            ], 201);
        });
    }

    // increase and decrease quantity items 
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1'
            ],
        ]);

        $cart = Cart::where(
            'user_id',
            $request->user()->id
        )->first();

        if (!$cart) {
            return response()->json([
                'success' => false,
                'message' => 'Cart not found',
            ], 404);
        }

        $item = $cart->items()
            ->with('variant')
            ->findOrFail($id);

        if ($validated['quantity'] > $item->variant->stock) {
            return response()->json([
                'success' => false,
                'message' => 'Not enough stock',
            ], 422);
        }

        $item->update([
            'quantity' => $validated['quantity'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cart updated successfully',
            'data' => $item,
        ]);
    }

    // remove cart
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where(
            'user_id',
            $request->user()->id
        )->firstOrFail();

        $item = $cart->items()->findOrFail($id);

        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item removed successfully',
        ]);
    }

    //clear cart
    public function clear(Request $request)
    {
        $cart = Cart::where(
            'user_id',
            $request->user()->id
        )->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared successfully',
        ]);
    }
}
