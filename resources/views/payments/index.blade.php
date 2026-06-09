@extends('layouts.app')

@section('title', 'Payments')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Payment Collections</h2>
                    <a href="{{ route('payments.create') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                        + Record Payment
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
        <a href="{{ route('payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
    </div>
</form>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Receipt #</th>
                                <th class="px-4 py-2 text-left">Date</th>
                                <th class="px-4 py-2 text-left">Customer</th>
                                <th class="px-4 py-2 text-right">Amount</th>
                                <th class="px-4 py-2 text-left">Reference</th>
                                <th class="px-4 py-2 text-center">Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                            <tr class="border-b">
                                <td class="px-4 py-2">PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-4 py-2">{{ $payment->payment_date->format('M d, Y') }}</td>
                                <td class="px-4 py-2">{{ $payment->creditSale->customer->name }}</td>
                                <td class="px-4 py-2 text-right font-bold text-green-600">+₱{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-4 py-2">{{ $payment->reference_number ?? 'N/A' }}</td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('payments.receipt', $payment) }}" class="text-blue-600 hover:text-blue-800" target="_blank">Print</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-2 text-center text-gray-500">No payments recorded</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div class="mt-4">
                    {{ $payments->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 