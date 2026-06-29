@extends('admin.layouts.app')

@section('title', 'Analytics')

@section('content')
<h1 class="text-2xl font-bold mb-6">Analytics</h1>
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Revenue</div>
        <div class="text-2xl font-bold">${{ number_format($thisMonthRevenue + $lastMonthRevenue, 2) }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">This Month Revenue</div>
        <div class="text-2xl font-bold">${{ number_format($thisMonthRevenue, 2) }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Last Month Revenue</div>
        <div class="text-2xl font-bold">${{ number_format($lastMonthRevenue, 2) }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Orders</div>
        <div class="text-2xl font-bold">{{ $totalOrders }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Pending Orders</div>
        <div class="text-2xl font-bold">{{ $pendingOrders }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Users</div>
        <div class="text-2xl font-bold">{{ $totalUsers }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Products</div>
        <div class="text-2xl font-bold">{{ $totalProducts }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Avg Order Value</div>
        <div class="text-2xl font-bold">${{ $totalOrders ? number_format(($thisMonthRevenue + $lastMonthRevenue) / $totalOrders, 2) : '0.00' }}</div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Top Selling Products</h2>
        @forelse($topProducts as $product)
        <div class="flex justify-between items-center border-b py-2">
            <div>
                <div class="font-semibold">{{ $product->product_title }}</div>
                <div class="text-sm text-gray-500">{{ $product->total_sold }} sold</div>
            </div>
            <div class="text-right">
                <div class="font-semibold">${{ number_format($product->total_revenue, 2) }}</div>
            </div>
        </div>
        @empty
        <p class="text-gray-500">No sales data yet.</p>
        @endforelse
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Monthly Revenue (Last 6 Months)</h2>
        @forelse($monthlyRevenue as $month)
        <div class="flex justify-between items-center border-b py-2">
            <div class="font-semibold">{{ $month['label'] }}</div>
            <div class="font-semibold">${{ number_format($month['revenue'], 2) }}</div>
        </div>
        @empty
        <p class="text-gray-500">No revenue data yet.</p>
        @endforelse
    </div>
</div>

<div class="mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-lg font-bold mb-4">Recent Orders</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b bg-gray-50">
                    <th class="p-3">Order #</th>
                    <th class="p-3">Customer</th>
                    <th class="p-3">Total</th>
                    <th class="p-3">Status</th>
                    <th class="p-3">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                <tr class="border-b">
                    <td class="p-3 font-mono">{{ $order->order_number }}</td>
                    <td class="p-3">{{ $order->customer_name }}</td>
                    <td class="p-3">${{ number_format($order->total, 2) }}</td>
                    <td class="p-3">
                        @if($order->status === 'Pending')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Pending</span>
                        @elseif($order->status === 'Completed')
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Completed</span>
                        @else
                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td class="p-3 text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-500">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
