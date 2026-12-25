<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminOrderController extends Controller
{
    // get all orders
    public function index(Request $request)
    {
        $orders = Order::with([
            'user:id,name,email',
            'items',
        ])
            ->latest()
            ->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $orders,
        ]);
    }

    // get order details
    public function show($id)
    {
        $order = Order::with([
            'user:id,name,email',
            'items',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $order,
        ]);
    }

    public function updatePaymentStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'payment_status' => [
                'required',
                Rule::in(['paid']),
            ],
        ]);

        $order = DB::transaction(function () use ($id, $validated) {
            $order = Order::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($order->payment_method !== 'cod' || $order->status !== 'delivered') {
                throw ValidationException::withMessages([
                    'payment_status' => [
                        'Payment can only be confirmed for delivered COD orders.',
                    ],
                ]);
            }

            if ($order->payment_status === 'paid') {
                throw ValidationException::withMessages([
                    'payment_status' => [
                        'This order has already been paid.',
                    ],
                ]);
            }

            $order->payment_status = $validated['payment_status'];
            $order->save();

            return $order->load([
                'user:id,name,email',
                'items',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Order payment status updated successfully',
            'data' => $order,
        ]);
    }

    // update orders

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                'string',
                Rule::in([
                    'confirmed',
                    'processing',
                    'shipped',
                    'delivered',
                    'cancelled',
                ]),
            ],
        ]);

        $order = DB::transaction(function () use (
            $id,
            $validated
        ) {

            $order = Order::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $order->status;
            $newStatus = $validated['status'];

            // Prevent changing completed or cancelled orders
            if (in_array($oldStatus, [
                'delivered',
                'cancelled',
            ])) {
                throw ValidationException::withMessages([
                    'status' => [
                        'This order can no longer be updated.',
                    ],
                ]);
            }

            // Validate status flow
            $allowedTransitions = [
                'pending' => ['confirmed', 'cancelled'],
                'confirmed' => ['processing', 'cancelled'],
                'processing' => ['shipped', 'cancelled'],
                'shipped' => ['delivered'],
            ];

            if (! in_array(
                $newStatus,
                $allowedTransitions[$oldStatus] ?? []
            )) {
                throw ValidationException::withMessages([
                    'status' => [
                        'Invalid order status transition.',
                    ],
                ]);
            }

            // Restore stock if order is cancelled
            if ($newStatus === 'cancelled') {

                $order->load('items');

                foreach ($order->items as $item) {

                    if ($item->product_variant_id) {

                        $variant = ProductVariant::where(
                            'id',
                            $item->product_variant_id
                        )
                            ->lockForUpdate()
                            ->first();

                        if ($variant) {
                            $variant->increment(
                                'stock',
                                $item->quantity
                            );
                        }
                    }
                }
            }

            $order->status = $newStatus;

            $order->save();

            return $order->load([
                'user:id,name,email',
                'items',
            ]);
        });

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully',
            'data' => $order,
        ]);
    }
}
