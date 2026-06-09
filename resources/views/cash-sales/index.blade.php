@extends('layouts.app')

@section('title', 'Cash Sales')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Cash Sales Transactions</h2>
                    <a href="{{ route('cash-sales.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + New Cash Sale
                    </a>
                </div>
                
                <form method="GET" class="mb-6 flex gap-4 items-end">
    <div>
        <label class="block text-xs text-gray-500 mb-1">From Date</label>
        <input type="date" name="start_date" value="{{ request('start_date') }}" class="px-3 py-2 border rounded-md">
    </div>
    <div>
        <label class="block text-xs text-gray-500 mb-1">To Date</label>
        <input type="date" name="end_date" value="{{ request('end_date') }}" class="px-3 py-2 border rounded-md">
    </div>
    <div>
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Filter</button>
        <a href="{{ route('cash-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
    </div>
</form>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-6 py-3 text-left">Receipt #</th>
                                <th class="px-6 py-3 text-left">Date</th>
                                <th class="px-6 py-3 text-left">Cashier</th>
                                <th class="px-6 py-3 text-right">Total Amount</th>
                                <th class="px-6 py-3 text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cashSales as $sale)
                            <tr class="border-b hover:bg-gray-50">
                                <td class="px-6 py-4">CS-{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4">{{ $sale->sale_date->format('M d, Y h:i A') }}</td>
                                <td class="px-6 py-4">{{ $sale->user->name }}</td>
                                <td class="px-6 py-4 text-right font-bold">₱{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('cash-sales.show', $sale) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                    <form action="{{ route('cash-sales.destroy', $sale) }}" method="POST" class="inline ml-2">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this sale?')">Delete</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-center text-gray-500">No cash sales found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $cashSales->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection