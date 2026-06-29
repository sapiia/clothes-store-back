@extends('admin.layouts.app')

@section('title', $product->exists ? 'Edit Product' : 'Create Product')

@section('content')
<div class="max-w-2xl">
    <h1 class="text-2xl font-bold mb-4">{{ $product->exists ? 'Edit' : 'Create' }} Product</h1>
    <form method="POST" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" enctype="multipart/form-data">
        @csrf
        @if($product->exists)
            @method('PUT')
        @endif
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full border rounded p-2" required>
            @error('name')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Slug</label>
            <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="w-full border rounded p-2">
            @error('slug')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Category</label>
            <select name="category_id" class="w-full border rounded p-2" required>
                <option value="">Select category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Description</label>
            <textarea name="description" class="w-full border rounded p-2" rows="3">{{ old('description', $product->description ?? '') }}</textarea>
            @error('description')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Price</label>
            <input type="number" name="price" step="0.01" value="{{ old('price', $product->price ?? '') }}" class="w-full border rounded p-2" required>
            @error('price')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" class="w-full border rounded p-2" required>
            @error('stock')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Rating (1-5)</label>
            <select name="rating" class="w-full border rounded p-2" required>
                @for($i = 1; $i <= 5; $i++)
                    <option value="{{ $i }}" @selected(old('rating', $product->rating ?? 5) == $i)>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                @endfor
            </select>
            @error('rating')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Available Sizes</label>
            <div class="flex flex-wrap gap-2 mt-1">
                @php
                    $availableSizes = ['XS', 'S', 'M', 'L', 'XL', 'One Size'];
                    $selectedSizes = old('sizes', $product->sizes ?? ['XS', 'S', 'M', 'L']);
                @endphp
                @foreach($availableSizes as $size)
                    <label class="flex items-center gap-1 text-sm cursor-pointer">
                        <input type="checkbox" name="sizes[]" value="{{ $size }}" 
                            {{ in_array($size, old('sizes', $product->sizes ?? ['XS', 'S', 'M', 'L'])) ? 'checked' : '' }}
                            class="w-4 h-4">
                        <span>{{ $size }}</span>
                    </label>
                @endforeach
            </div>
            @error('sizes')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Image</label>
            <input type="file" name="image" class="w-full border rounded p-2">
            @error('image')<div class="text-red-600 text-sm mt-1">{{ $message }}</div>@enderror
            @if(!empty($product->image))
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Current image" class="h-24 w-24 object-cover rounded">
                </div>
            @endif
        </div>
        <a href="{{ route('admin.products.index') }}" class="mr-2 px-4 py-2 border rounded hover:bg-gray-50">Cancel</a>
        <button type="submit" class="bg-gray-900 text-white px-4 py-2 rounded hover:bg-gray-700">Save</button>
    </form>
</div>
@endsection
