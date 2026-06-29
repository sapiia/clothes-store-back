<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Get all active products
     */
    public function index(Request $request)
    {
        $query = Product::with('category')->latest();

        if (! $request->boolean('all')) {
            $query->whereIn('status', ['active', 'limited']);
        }

        if ($request->has('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category)
                  ->orWhere('name', $request->category);
            });
        }

        $products = $query->latest()->get()->map(function ($product) {
            return $this->formatProduct($product);
        });

        return response()->json($products);
    }

    /**
     * Search products by keyword
     */
    public function search($keyword)
    {
        $products = Product::with('category')
            ->whereIn('status', ['active', 'limited'])
            ->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                      ->orWhere('description', 'like', "%{$keyword}%");
            })
            ->latest()
            ->get()
            ->map(function ($product) {
                return $this->formatProduct($product);
            });

        return response()->json($products);
    }

    /**
     * Get single product by ID
     */
    public function show(Product $product)
    {
        $product->load(['category', 'reviews']);

        return response()->json($this->formatProduct($product, true));
    }

    /**
     * Add review to a product
     */
    public function addReview(Request $request, Product $product)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $review = Review::create([
            'product_id' => $product->id,
            'user_name' => $request->user()->name,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? '',
        ]);

        return response()->json([
            'message' => 'Review saved successfully',
            'review' => [
                'id' => $review->id,
                'product_id' => $review->product_id,
                'user_name' => $review->user_name,
                'rating' => $review->rating,
                'comment' => $review->comment,
                'created_at' => $review->created_at->format('Y-m-d'),
            ],
        ], 201);
    }

    /**
     * Format product for API response
     */
    private function formatProduct(Product $product, bool $withDetails = false): array
    {
        $base = [
            'id' => $product->id,
            'title' => $product->name,
            'sku' => 'LX-' . str_pad($product->id, 4, '0', STR_PAD_LEFT),
            'category' => $product->category->name ?? '',
            'price' => (float) $product->price,
            'image' => $product->image ? asset('storage/' . $product->image) : '',
            'stock' => $product->stock,
            'status' => $product->stock === 0 ? 'archive' : ($product->stock <= 15 ? 'limited' : 'active'),
            'description' => $product->description ?? '',
            'sizes' => ['XS', 'S', 'M', 'L'],
            'colors' => ['Charcoal', 'Off-White'],
            'rating' => $product->reviews()->avg('rating') ?? 5,
        ];

        if ($withDetails) {
            $base['reviews'] = $product->reviews->map(function ($review) {
                return [
                    'id' => $review->id,
                    'product_id' => $review->product_id,
                    'user_name' => $review->user_name,
                    'rating' => (int) $review->rating,
                    'comment' => $review->comment,
                    'created_at' => $review->created_at->format('Y-m-d'),
                ];
            })->values();
        }

        return $base;
    }
}