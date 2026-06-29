@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-bold mb-6">Dashboard</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Orders</div>
        <div class="text-3xl font-bold">{{ \App\Models\Order::count() }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Revenue</div>
        <div class="text-3xl font-bold">${{ number_format(\App\Models\Order::sum('total'), 2) }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Total Users</div>
        <div class="text-3xl font-bold">{{ \App\Models\User::count() }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Products</div>
        <div class="text-3xl font-bold">{{ \App\Models\Product::count() }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Categories</div>
        <div class="text-3xl font-bold">{{ \App\Models\Category::count() }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Low Stock</div>
        <div class="text-3xl font-bold">{{ \App\Models\Product::where('stock', '<', 5)->count() }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Pending Orders</div>
        <div class="text-3xl font-bold">{{ \App\Models\Order::where('status', 'Pending')->count() }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">Today's Revenue</div>
        <div class="text-3xl font-bold">${{ number_format(\App\Models\Order::whereDate('created_at', today())->sum('total'), 2) }}</div>
    </div>
    <div class="bg-white p-6 rounded shadow">
        <div class="text-gray-500 text-sm">This Month Revenue</div>
        <div class="text-3xl font-bold">${{ number_format(\App\Models\Order::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->sum('total'), 2) }}</div>
    </div>
</div>

<div class="mt-8 bg-white p-6 rounded shadow">
    <h2 class="text-xl font-bold mb-4">Recent Orders</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b">
                    <th class="p-2">Order #</th>
                    <th class="p-2">Customer</th>
                    <th class="p-2">Total</th>
                    <th class="p-2">Status</th>
                    <th class="p-2">Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse(\App\Models\Order::with('user')->latest()->take(5)->get() as $order)
                <tr class="border-b">
                    <td class="p-2">{{ $order->order_number }}</td>
                    <td class="p-2">{{ $order->customer_name }}</td>
                    <td class="p-2">${{ number_format($order->total, 2) }}</td>
                    <td class="p-2">
                        @if($order->status === 'Pending')
                        <span class="px-2 py-1 bg-yellow-100 text-yellow-800 rounded text-xs">Pending</span>
                        @elseif($order->status === 'Completed')
                        <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-xs">Completed</span>
                        @else
                        <span class="px-2 py-1 bg-red-100 text-red-800 rounded text-xs">{{ $order->status }}</span>
                        @endif
                    </td>
                    <td class="p-2">{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="p-4 text-center text-gray-500">No orders yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4 text-right">
        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline">View All Orders &rarr;</a>
    </div>
</div>
@endsection
