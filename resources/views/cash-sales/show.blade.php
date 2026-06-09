@extends('layouts.app')

@section('title', 'Cash Sale Details')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Cash Sale Details</h2>
                    <div>
                        <a href="{{ route('cash-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            ← Back to List
                        </a>
                        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded ml-2">
                            🖨️ Print
                        </button>
                    </div>
                </div>
                
                <div class="border rounded-lg p-6">
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Receipt Number</p>
                        <p class="text-xl font-bold">CS-{{ str_pad($cashSale->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Sale Date & Time</p>
                        <p class="text-lg">{{ $cashSale->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Cashier</p>
                        <p class="text-lg">{{ $cashSale->user->name }}</p>
                    </div>
                    
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Products Purchased</p>
                        <table class="min-w-full mt-2">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">Product</th>
                                    <th class="px-4 py-2 text-right">Quantity</th>
                                    <th class="px-4 py-2 text-right">Price</th>
                                    <th class="px-4 py-2 text-right">Total</th>
                                 </tr>
                            </thead>
                            <tbody>
                                @foreach($cashSale->items as $item)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $item->product->name }}</td>
                                    <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                                    <td class="px-4 py-2 text-right">₱{{ number_format($item->price, 2) }}</td>
                                    <td class="px-4 py-2 text-right">₱{{ number_format($item->total, 2) }}</td>
                                 </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50 font-bold">
                                    <td colspan="3" class="px-4 py-2 text-right">TOTAL AMOUNT:</td>
                                    <td class="px-4 py-2 text-right">₱{{ number_format($cashSale->total_amount, 2) }}</td>
                                 </tr>
                            </tfoot>
                        </table>
                    </div>
                    
                    @if($cashSale->notes)
                    <div class="mb-4">
                        <p class="text-gray-600 text-sm">Notes</p>
                        <p class="text-gray-700">{{ $cashSale->notes }}</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        button, .bg-gray-500, .bg-blue-600 {
            display: none !important;
        }
        .py-12 {
            padding: 0;
        }
    }
</style>
@endsection