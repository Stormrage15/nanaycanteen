@extends('layouts.app')

@section('title', 'Product Details')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Product Details</h2>
                    <div>
                        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            ← Back to List
                        </a>
                        <a href="{{ route('products.edit', $product) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded ml-2">
                            Edit Product
                        </a>
                    </div>
                </div>
                
                <div class="border rounded-lg p-6">
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Product Name</p>
                        <p class="text-xl font-bold">{{ $product->name }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Category</p>
                        <p class="text-lg capitalize">{{ str_replace('_', ' ', $product->category) }}</p>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <p class="text-gray-600 text-sm">Selling Price</p>
                            <p class="text-2xl font-bold text-green-600">₱{{ number_format($product->selling_price, 2) }}</p>
                        </div>
                        <div>
                            <p class="text-gray-600 text-sm">Investment Cost (Puhunan)</p>
                            <p class="text-2xl font-bold text-blue-600">₱{{ number_format($product->investment_cost, 2) }}</p>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Profit per Unit</p>
                        <p class="text-xl font-bold text-purple-600">₱{{ number_format($product->profit, 2) }}</p>
                    </div>
                    
                    @if($product->description)
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Description</p>
                        <p class="text-gray-700">{{ $product->description }}</p>
                    </div>
                    @endif
                    
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Status</p>
                        <p>
                            @if($product->is_active)
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Active</span>
                            @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Inactive</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection