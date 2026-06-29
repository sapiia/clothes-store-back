<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $now = Carbon::now();
        $startOfMonth = $now->copy()->startOfMonth();
        $startOfLastMonth = $now->copy()->subMonth()->startOfMonth();
        $endOfLastMonth = $now->copy()->subMonth()->endOfMonth();

        $thisMonthRevenue = Order::where('created_at', '>=', $startOfMonth)->sum('total');
        $lastMonthRevenue = Order::whereBetween('created_at', [$startOfLastMonth, $endOfLastMonth])->sum('total');

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'Pending')->count();
        $totalUsers = User::count();
        $totalProducts = Product::count();

        $topProducts = OrderItem::select('product_id', 'product_title')
            ->selectRaw('SUM(quantity) as total_sold')
            ->selectRaw('SUM(quantity * price) as total_revenue')
            ->groupBy('product_id', 'product_title')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $recentOrders = Order::with('user')->latest()->take(10)->get();

        $monthlyRevenue = Order::where('created_at', '>=', $now->copy()->subMonths(6))->get()
            ->groupBy(fn ($order) => $order->created_at->format('Y-m'))
            ->map(fn ($orders, $key) => [
                'label' => Carbon::createFromFormat('Y-m', $key)->format('M Y'),
                'revenue' => (float) $orders->sum('total'),
            ])
            ->values()
            ->all();

        return view('admin.analytics.index', compact(
            'thisMonthRevenue',
            'lastMonthRevenue',
            'totalOrders',
            'pendingOrders',
            'totalUsers',
            'totalProducts',
            'topProducts',
            'recentOrders',
            'monthlyRevenue'
        ));
    }
}
