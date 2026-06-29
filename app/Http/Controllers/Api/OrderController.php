<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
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
            'cart' => 'required|array',
            'cart.*.product_id' => 'required|exists:products,id',
            'cart.*.quantity' => 'required|integer|min:1',
            'cart.*.size' => 'required|string',
            'cart.*.color' => 'required|string',
        ]);

        $cart = collect($validated['cart']);
        $total = 0;

        // Calculate total and update stock
        foreach ($cart as $item) {
            $product = \App\Models\Product::find($item['product_id']);
            $total += $product->price * $item['quantity'];
            
            // Update stock
            $product->decrement('stock', $item['quantity']);
        }

        // Create order
        $order = Order::create([
            'user_id' => $request->user()->id,
            'order_number' => 'LX-' . rand(90000, 99999),
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'total' => $total,
            'status' => 'Pending',
        ]);

        // Create order items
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

        return response()->json([
            'message' => 'Order recorded successfully',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'total' => (float) $order->total,
            'status' => $order->status,
        ], 201);
    }
}