<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    /**
     * Get user's wishlist
     */
    public function index(Request $request)
    {
        $wishlist = Wishlist::where('user_id', $request->user()->id)
            ->with('product')
            ->get()
            ->map(function ($item) {
                $product = $item->product;
                return [
                    'id' => $product->id,
                    'title' => $product->name,
                    'sku' => 'LX-' . str_pad($product->id, 4, '0', STR_PAD_LEFT),
                    'category' => $product->category->name ?? '',
                    'price' => (float) $product->price,
                    'image' => $product->image ? asset('storage/' . $product->image) : '',
                    'rating' => 5,
                    'stock' => $product->stock,
                    'status' => $product->stock === 0 ? 'archive' : ($product->stock <= 15 ? 'limited' : 'active'),
                    'description' => $product->description ?? '',
                    'sizes' => ['XS', 'S', 'M', 'L'],
                    'colors' => ['Charcoal', 'Off-White'],
                    'reviews' => [],
                ];
            });

        return response()->json($wishlist);
    }

    /**
     * Toggle product in wishlist
     */
    public function toggle(Request $request, Product $product)
    {
        $wishlistItem = Wishlist::where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->first();

        if ($wishlistItem) {
            $wishlistItem->delete();
            return response()->json([
                'message' => 'Product removed from wishlist',
                'attached' => [],
                'detached' => [$product->id],
            ]);
        }

        Wishlist::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
        ]);

        return response()->json([
            'message' => 'Product added to wishlist',
            'attached' => [$product->id],
            'detached' => [],
        ]);
    }
}