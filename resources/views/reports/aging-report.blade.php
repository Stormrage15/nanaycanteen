@extends('layouts.app')

@section('title', 'Aging of Utang Report')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Aging of Utang Report</h2>
                    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        🖨️ Print Report
                    </button>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-green-100 p-4 rounded text-center">
                        <p class="text-sm text-gray-600">Less than 30 days</p>
                        <p class="text-2xl font-bold text-green-700">₱{{ number_format($aging['less_than_30'], 2) }}</p>
                    </div>
                    <div class="bg-yellow-100 p-4 rounded text-center">
                        <p class="text-sm text-gray-600">30 - 60 days</p>
                        <p class="text-2xl font-bold text-yellow-700">₱{{ number_format($aging['thirty_to_sixty'], 2) }}</p>
                    </div>
                    <div class="bg-red-100 p-4 rounded text-center">
                        <p class="text-sm text-gray-600">More than 60 days</p>
                        <p class="text-2xl font-bold text-red-700">₱{{ number_format($aging['more_than_sixty'], 2) }}</p>
                    </div>
                </div>
                
                <h3 class="text-lg font-bold mb-4">Overdue Credit Sales Details</h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Customer</th>
                                <th class="px-4 py-2 text-left">Sale Date</th>
                                <th class="px-4 py-2 text-left">Due Date</th>
                                <th class="px-4 py-2 text-right">Total Amount</th>
                                <th class="px-4 py-2 text-right">Balance</th>
                                <th class="px-4 py-2 text-center">Days Overdue</th>
                                <th class="px-4 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($overdueSales as $sale)
                            @php
                                $daysOverdue = now()->diffInDays($sale->due_date);
                                $rowClass = $daysOverdue > 60 ? 'bg-red-50' : ($daysOverdue > 30 ? 'bg-yellow-50' : '');
                            @endphp
                            <tr class="border-b {{ $rowClass }}">
                                <td class="px-4 py-2">{{ $sale->customer->name }}</td>
                                <td class="px-4 py-2">{{ $sale->sale_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2 text-red-600 font-bold">{{ $sale->due_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-4 py-2 text-right font-bold">₱{{ number_format($sale->remaining_balance, 2) }}</td>
                                <td class="px-4 py-2 text-center">{{ $daysOverdue }} days</td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('payments.create', ['credit_sale_id' => $sale->id]) }}" class="bg-green-500 text-white px-2 py-1 rounded text-xs">Record Payment</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="px-4 py-2 text-center text-gray-500">No overdue utang found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection