@extends('admin.layouts.app')

@section('title', 'Users')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Users</h1>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="border-b bg-gray-50">
                <th class="p-3">Name</th>
                <th class="p-3">Email</th>
                <th class="p-3">Role</th>
                <th class="p-3">Orders</th>
                <th class="p-3">Joined</th>
                <th class="p-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
            <tr class="border-b hover:bg-gray-50">
                <td class="p-3 font-semibold">{{ $user->name }}</td>
                <td class="p-3 text-sm">{{ $user->email }}</td>
                <td class="p-3">
                    <span class="px-2 py-1 rounded text-xs {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                        {{ $user->role }}
                    </span>
                </td>
                <td class="p-3">{{ $user->orders_count }}</td>
                <td class="p-3 text-sm">{{ $user->created_at->format('M d, Y') }}</td>
                <td class="p-3 text-sm">
                    <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline">View</a>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="p-6 text-center text-gray-500">No users found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $users->links() }}
</div>
@endsection
