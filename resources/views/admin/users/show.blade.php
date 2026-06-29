@extends('admin.layouts.app')

@section('title', 'User ' . $user->name)

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">User: {{ $user->name }}</h1>
    <a href="{{ route('admin.users.index') }}" class="text-blue-600 hover:underline">&larr; Back</a>
</div>
<div class="grid grid-cols-1 gap-6">
    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Profile</h2>
        <div class="space-y-2 text-sm">
            <div><span class="font-semibold">Name:</span> {{ $user->name }}</div>
            <div><span class="font-semibold">Email:</span> {{ $user->email }}</div>
            <div><span class="font-semibold">Role:</span> {{ $user->role }}</div>
            <div><span class="font-semibold">Total Orders:</span> {{ $user->orders->count() }}</div>
            <div><span class="font-semibold">Joined:</span> {{ $user->created_at->format('M d, Y H:i') }}</div>
        </div>
    </div>

    <div class="bg-white p-6 rounded shadow">
        <h2 class="text-lg font-bold mb-4">Recent Orders</h2>
        @if($orders->count())
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50">
                        <th class="p-2">Order #</th>
                        <th class="p-2">Total</th>
                        <th class="p-2">Status</th>
                        <th class="p-2">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr class="border-b">
                        <td class="p-2">{{ $order->order_number }}</td>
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
                        <td class="p-2 text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500">No orders for this user.</p>
        @endif
    </div>
</div>
@endsection
