@extends('admin.layouts.app')

@section('title', 'Orders')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Orders</h1>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="p-3">Order #</th>
                <th class="p-3">Customer</th>
                <th class="p-3">Email</th>
                <th class="p-3">Total</th>
                <th class="p-3">Status</th>
                <th class="p-3">Date</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 font-mono">{{ $order->order_number }}</td>
                <td class="p-3">{{ $order->customer_name }}</td>
                <td class="p-3 text-sm">{{ $order->customer_email }}</td>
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
                <td class="p-3 text-sm">
                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:underline mr-3">View</a>
                    <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="inline" onsubmit="return confirm('Delete this order?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:underline">Delete</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-6 text-center text-gray-500">No orders found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
