<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Get user's order history
     */
    public function index(Request $request)
    {
        $orders = Order::where('user_id', $request->user()->id)
            ->with('items')
            ->latest()
            ->get()
            ->map(function ($order) {
                return [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'customer_name' => $order->customer_name,
                    'customer_email' => $order->customer_email,
                    'date' => $order->created_at->format('M d, Y'),
                    'status' => $order->status,
                    'items' => $order->items->map(function ($item) {
                        return [
                            'id' => $item->id,
                            'product_id' => $item->product_id,
                            'product_title' => $item->product_title,
                            'price' => (float) $item->price,
                            'quantity' => $item->quantity,
                            'size' => $item->size,
                            'color' => $item->color,
                        ];
                    }),
                    'total' => (float) $order->total,
                ];
            });

        return response()->json($orders);
    }

    /**
     * Checkout - create order from cart
     */
    public function checkout(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email',
            'cart' => 'required|array|min:1',
            'cart.*.product_id' => 'required|integer|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.size' => 'required|string|max:50',
            'cart.*.color' => 'required|string|max:50',
        ]);

        $cart = collect($validated['cart']);

        DB::beginTransaction();

        try {
            $total = 0;

            foreach ($cart as $item) {
                $product = \App\Models\Product::where('id', $item['product_id'])->lockForUpdate()->firstOrFail();
                $total += $product->price * $item['quantity'];

                if ($product->stock < $item['quantity']) {
                    DB::rollBack();
                    return response()->json([
                        'message' => 'Insufficient stock for product: ' . $product->name,
                    ], 422);
                }

                $product->decrement('stock', $item['quantity']);
            }

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_number' => 'LX-' . strtoupper(Str::random(5)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'total' => $total,
                'status' => 'Pending',
            ]);

            foreach ($cart as $item) {
                $product = \App\Models\Product::find($item['product_id']);
                $order->items()->create([
                    'product_id' => $item['product_id'],
                    'product_title' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'size' => $item['size'],
                    'color' => $item['color'],
                ]);
            }

            DB::commit();

            return response()->json([
                'message' => 'Order recorded successfully',
                'order_id' => $order->id,
                'order_number' => $order->order_number,
                'total' => (float) $order->total,
                'status' => $order->status,
            ], 201);
        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Order failed: ' . $e->getMessage(),
            ], 500);
        }
    }
}
