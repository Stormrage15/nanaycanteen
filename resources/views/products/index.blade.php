@extends('layouts.app')

@section('title', 'Products')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Product Management</h2>
                    <a href="{{ route('products.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + Add New Product
                    </a>
                </div>
                
                <form method="GET" class="mb-6 flex gap-4 items-end">
    <div class="w-64">
        <input type="text" name="search" placeholder="Search products..." 
               value="{{ request('search') }}" class="w-full px-3 py-2 border rounded-md">
    </div>
    <div>
        <select name="category" class="w-48 px-3 py-2 border rounded-md pr-8">
            <option value="">All Categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ ucfirst(str_replace('_', ' ', $cat)) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Filter</button>
        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
    </div>
</form>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-6 py-3 text-left">Name</th>
                                <th class="px-6 py-3 text-left">Category</th>
                                <th class="px-6 py-3 text-right">Selling Price</th>
                                <th class="px-6 py-3 text-right">Investment Cost</th>
                                <th class="px-6 py-3 text-right">Profit</th>
                                <th class="px-6 py-3 text-center">Status</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($products as $product)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4 font-medium">{{ $product->name }}</td>
                                <td class="px-6 py-4 capitalize">{{ str_replace('_', ' ', $product->category) }}</td>
                                <td class="px-6 py-4 text-right">₱{{ number_format($product->selling_price, 2) }}</td>
                                <td class="px-6 py-4 text-right">₱{{ number_format($product->investment_cost, 2) }}</td>
                                <td class="px-6 py-4 text-right text-green-600">₱{{ number_format($product->profit, 2) }}</td>
                                <td class="px-6 py-4 text-center">
                                    @if($product->is_active)
                                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Active</span>
                                    @else
                                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Inactive</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-900 mr-2">View</a>
                                    <a href="{{ route('products.edit', $product) }}" class="text-green-600 hover:text-green-900 mr-2">Edit</a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this product?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">No products found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection