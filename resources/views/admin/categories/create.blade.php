@extends('admin.layouts.app')

@section('title', $category->exists ? 'Edit Category' : 'Create Category')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-4">{{ $category->exists ? 'Edit' : 'Create' }} Category</h1>
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}">
        @csrf
        @if($category->exists)
            @method('PUT')
        @endif
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name) }}" class="w-full border rounded p-2" required>
            @error('name')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full border rounded p-2" required>
            @error('slug')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" class="w-full border rounded p-2" rows="3">{{ old('description', $category->description) }}</textarea>
            @error('description')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <a href="{{ route('admin.categories.index') }}" class="mr-2 px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
        <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-700">Save</button>
    </form>
</div>
@endsection
