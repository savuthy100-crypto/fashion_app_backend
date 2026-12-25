<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validate request
        $validated = $request->validate([
            'address_id' => [
                'required',
                'integer',
                'exists:tb_addresses,id',
            ],
        ]);

        $user = $request->user();

        // 2. Start database transaction
        $order = DB::transaction(function () use ($user, $validated) {

            // 3. Find address belonging to authenticated user
            $address = $user->addresses()
                ->where('id', $validated['address_id'])
                ->first();

            if (! $address) {
                throw ValidationException::withMessages([
                    'address_id' => [
                        'The selected address does not belong to you.',
                    ],
                ]);
            }

            // 4. Find customer's cart
            $cart = Cart::where('user_id', $user->id)
                ->lockForUpdate()
                ->first();

            if (! $cart) {
                throw ValidationException::withMessages([
                    'cart' => ['Your cart is empty.'],
                ]);
            }

            // 5. Get cart items
            $cartItems = $cart->items()
                ->with('variant.product')
                ->get();

            if ($cartItems->isEmpty()) {
                throw ValidationException::withMessages([
                    'cart' => ['Your cart is empty.'],
                ]);
            }

            $subtotalInCents = 0;
            $orderItems = [];

            // 6. Validate products and variants
            foreach ($cartItems as $cartItem) {

                $variant = ProductVariant::where(
                    'id',
                    $cartItem->product_variant_id
                )
                    ->lockForUpdate()
                    ->first();

                if (! $variant || ! $variant->product) {
                    throw ValidationException::withMessages([
                        'product' => [
                            'A product is no longer available.',
                        ],
                    ]);
                }

                $product = $variant->product;

                if (! $product->is_active) {
                    throw ValidationException::withMessages([
                        'product' => [
                            $product->name.' is unavailable.',
                        ],
                    ]);
                }

                if ($cartItem->quantity <= 0) {
                    throw ValidationException::withMessages([
                        'quantity' => [
                            'Product quantity must be greater than zero.',
                        ],
                    ]);
                }

                if ($variant->stock < $cartItem->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => [
                            $product->name.' has insufficient stock.',
                        ],
                    ]);
                }

                $quantity = (int) $cartItem->quantity;
                $unitPriceInCents = $product->priceInCents();
                $lineTotalInCents = $unitPriceInCents * $quantity;
                $price = sprintf(
                    '%d.%02d',
                    intdiv($unitPriceInCents, 100),
                    $unitPriceInCents % 100
                );
                $lineTotal = sprintf(
                    '%d.%02d',
                    intdiv($lineTotalInCents, 100),
                    $lineTotalInCents % 100
                );

                $subtotalInCents += $lineTotalInCents;

                $orderItems[] = [
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'size' => $variant->size,
                    'color' => $variant->color,
                    'unit_price' => $price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ];
            }

            $subtotal = sprintf(
                '%d.%02d',
                intdiv($subtotalInCents, 100),
                $subtotalInCents % 100
            );
            $deliveryFee = '0.00';
            $total = $subtotal;

            // 9. Create order
            $order = Order::create([
                'user_id' => $user->id,

                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'address_line' => $address->address_line,
                'city' => $address->city,
                'province' => $address->province,
                'postal_code' => $address->postal_code,

                'subtotal' => $subtotal,
                'delivery_fee' => $deliveryFee,
                'total' => $total,

                'payment_method' => 'cod',
                'payment_status' => 'unpaid',
                'status' => 'pending',
            ]);

            // 10. Create order items and reduce stock
            foreach ($orderItems as $item) {

                $order->items()->create($item);

                $variant = ProductVariant::find(
                    $item['product_variant_id']
                );

                $variant->decrement(
                    'stock',
                    $item['quantity']
                );
            }

            // 11. Clear cart
            $cart->items()->delete();

            // 12. Return order with items
            return $order->load('items');
        });

        // 13. Return response
        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully.',
            'data' => $order,
        ], 201);
    }
}
