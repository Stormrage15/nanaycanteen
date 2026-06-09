@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-6">Edit Product</h2>
                
                <form method="POST" action="{{ route('products.update', $product) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Product Name *</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required
                               class="w-full px-3 py-2 border rounded-md @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Category *</label>
                        <select name="category" required class="w-full px-3 py-2 border rounded-md">
                            <option value="rice_meals" {{ old('category', $product->category) == 'rice_meals' ? 'selected' : '' }}>Rice Meals</option>
                            <option value="snacks" {{ old('category', $product->category) == 'snacks' ? 'selected' : '' }}>Snacks</option>
                            <option value="drinks" {{ old('category', $product->category) == 'drinks' ? 'selected' : '' }}>Drinks</option>
                        </select>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Selling Price *</label>
                            <input type="number" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" step="0.01" required
                                   class="w-full px-3 py-2 border rounded-md">
                        </div>
                        <div>
                            <label class="block text-gray-700 text-sm font-bold mb-2">Investment Cost *</label>
                            <input type="number" name="investment_cost" value="{{ old('investment_cost', $product->investment_cost) }}" step="0.01" required
                                   class="w-full px-3 py-2 border rounded-md">
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
                        <textarea name="description" rows="3" class="w-full px-3 py-2 border rounded-md">{{ old('description', $product->description) }}</textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="inline-flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="mr-2">
                            <span class="text-gray-700">Product is active</span>
                        </label>
                    </div>
                    
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Update Product</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection