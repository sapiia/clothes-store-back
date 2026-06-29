<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Get user's cart (returns empty array for now as cart is frontend-managed)
     */
    public function show(Request $request)
    {
        // Note: Cart is typically managed via frontend state or session
        // This endpoint can be extended to use database cart if needed
        return response()->json([]);
    }
}