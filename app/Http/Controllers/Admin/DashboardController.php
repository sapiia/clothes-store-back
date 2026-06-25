<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'products' => Product::count(),
            'categories' => Category::count(),
            'lowStock' => Product::where('stock', '<', 5)->count(),
        ];

        return view('admin.dashboard', $data);
    }
}
