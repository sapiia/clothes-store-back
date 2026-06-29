@extends('admin.layouts.app')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Order {{ $order->order_number }}</h1>
    <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Order Info</h2>
        <div class="space-y-2 text-sm">
            <div><span class="font-semibold">Order Number:</span> {{ $order->order_number }}</div>
            <div><span class="font-semibold">Customer:</span> {{ $order->customer_name }}</div>
            <div><span class="font-semibold">Email:</span> {{ $order->customer_email }}</div>
            <div><span class="font-semibold">Total:</span> ${{ number_format($order->total, 2) }}</div>
            <div><span class="font-semibold">Status:</span> {{ $order->status }}</div>
            <div><span class="font-semibold">Date:</span> {{ $order->created_at->format('M d, Y H:i') }}</div>
        </div>
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="mt-4">
            @csrf
            <label class="block text-sm font-semibold mb-2">Update Status</label>
            <select name="status" class="border rounded p-2 w-full mb-2">
                <option value="Pending" {{ $order->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                <option value="Processing" {{ $order->status === 'Processing' ? 'selected' : '' }}>Processing</option>
                <option value="Completed" {{ $order->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                <option value="Cancelled" {{ $order->status === 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update Status</button>
        </form>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Order Items</h2>
        <div class="space-y-4">
            @forelse($order->items as $item)
            <div class="flex gap-4 items-center border-b pb-3">
                @if($item->product && $item->product->image)
                <img
                    src="{{ asset('storage/' . $item->product->image) }}"
                    alt="{{ $item->product_title }}"
                    class="w-16 h-16 object-cover rounded border border-gray-200"
                    onerror="this.style.display='none'"
                />
                @endif
                <div class="flex-1">
                    <div class="font-semibold">{{ $item->product_title }}</div>
                    <div class="text-sm text-gray-500">Qty: {{ $item->quantity }} | Size: {{ $item->size }} | Color: {{ $item->color }}</div>
                </div>
                <div class="text-right">
                    <div>${{ number_format($item->price, 2) }}</div>
                    <div class="text-sm text-gray-500">x{{ $item->quantity }}</div>
                </div>
            </div>
            @empty
            <p class="text-gray-500">No items in this order.</p>
            @endforelse
            @if($order->items->count())
            <div class="flex justify-between font-bold pt-2">
                <span>Total</span>
                <span>${{ number_format($order->total, 2) }}</span>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
