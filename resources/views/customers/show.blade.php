@extends('layouts.app')

@section('title', $customer->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Customer Info Card -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
            <div class="p-6">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-2xl font-bold">{{ $customer->name }}</h2>
                        <p class="text-gray-600 capitalize">{{ $customer->type }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-500">Outstanding Balance</p>
                        <p class="text-3xl font-bold text-red-600">₱{{ number_format($outstandingBalance, 2) }}</p>
                        <p class="text-sm">Credit Limit: ₱{{ number_format($customer->credit_limit, 2) }}</p>
                        <p class="text-sm">Remaining: ₱{{ number_format($customer->credit_limit - $outstandingBalance, 2) }}</p>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-4 pt-4 border-t">
                    <div>
                        <p class="text-gray-500 text-sm">Contact</p>
                        <p class="font-medium">{{ $customer->contact_number ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Email</p>
                        <p class="font-medium">{{ $customer->email ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Payday Schedule</p>
                        <p class="font-medium capitalize">{{ str_replace('_', ' ', $customer->payday_schedule) }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Status</p>
                        <p class="font-medium">
                            @if($customer->is_active)
                                <span class="text-green-600">Active</span>
                            @else
                                <span class="text-red-600">Inactive</span>
                            @endif
                        </p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Credit Sales History -->
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h3 class="text-xl font-bold mb-4">Credit Sales History</h3>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Date</th>
                                <th class="px-4 py-2 text-left">Due Date</th>
                                <th class="px-4 py-2 text-right">Amount</th>
                                <th class="px-4 py-2 text-right">Paid</th>
                                <th class="px-4 py-2 text-right">Balance</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($creditSales as $sale)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $sale->sale_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2 {{ $sale->due_date < now() && $sale->status != 'paid' ? 'text-red-600 font-bold' : '' }}">
                                    {{ $sale->due_date->format('M d, Y') }}
                                </td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($sale->total_amount, 2) }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($sale->paid_amount, 2) }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($sale->remaining_balance, 2) }}</td>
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
                                <td colspan="7" class="px-4 py-2 text-center text-gray-500">No credit sales recorded</td>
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