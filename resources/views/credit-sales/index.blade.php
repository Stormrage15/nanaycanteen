@extends('layouts.app')

@section('title', 'Credit Sales')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Credit Sales (Utang)</h2>
                    <a href="{{ route('credit-sales.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + New Credit Sale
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
        <a href="{{ route('credit-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
    </div>
</form>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Customer</th>
                                <th class="px-4 py-2 text-left">Date</th>
                                <th class="px-4 py-2 text-left">Due Date</th>
                                <th class="px-4 py-2 text-right">Total</th>
                                <th class="px-4 py-2 text-right">Paid</th>
                                <th class="px-4 py-2 text-right">Balance</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($creditSales as $sale)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $sale->customer->name }}</td>
                                <td class="px-4 py-2">{{ $sale->sale_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2 {{ $sale->isOverdue() ? 'text-red-600 font-bold' : '' }}">
                                    {{ $sale->due_date->format('M d, Y') }}
                                    @if($sale->isOverdue()) <span class="text-xs">(Overdue)</span> @endif
                                </td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($sale->paid_amount, 2) }}</td>
                                <td class="px-4 py-2 text-right font-bold text-red-600">₱{{ number_format($sale->remaining_balance, 2) }}</td>
                                <td class="px-4 py-2 text-center">
                                    <span class="px-2 py-1 rounded text-xs 
                                        @if($sale->status == 'paid') bg-green-100 text-green-800
                                        @elseif($sale->status == 'partially_paid') bg-yellow-100 text-yellow-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst(str_replace('_', ' ', $sale->status)) }}
                                    </span>
                                </td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('credit-sales.show', $sale) }}" class="text-blue-600 hover:text-blue-800 text-sm">View</a>
                                    @if($sale->status != 'paid')
                                        <a href="{{ route('payments.create', ['credit_sale_id' => $sale->id]) }}" class="text-green-600 hover:text-green-800 text-sm ml-2">Pay</a>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="px-4 py-2 text-center text-gray-500">No credit sales found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $creditSales->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection