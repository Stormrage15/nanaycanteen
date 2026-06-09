@extends('layouts.app')

@section('title', 'Collection Report')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Collection Report by Payday</h2>
                    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        🖨️ Print Report
                    </button>
                </div>
                
                <form method="GET" class="mb-6 flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-bold mb-1">Payday Date</label>
                        <input type="date" name="payday_date" value="{{ $payday }}" class="px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">View Report</button>
                        <a href="{{ route('reports.collection-report') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Today</a>
                    </div>
                </form>
                
                <div class="bg-green-50 p-4 rounded mb-4">
                    <p class="text-lg font-bold">Total Collected for {{ date('F d, Y', strtotime($payday)) }}: ₱{{ number_format($totalCollected, 2) }}</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Receipt #</th>
                                <th class="px-4 py-2 text-left">Customer</th>
                                <th class="px-4 py-2 text-left">Reference</th>
                                <th class="px-4 py-2 text-right">Amount</th>
                                <th class="px-4 py-2 text-left">Cashier</th>
                                <th class="px-4 py-2 text-center">Receipt</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($payments as $payment)
                            <tr class="border-b">
                                <td class="px-4 py-2">PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-4 py-2">{{ $payment->creditSale->customer->name }}</td>
                                <td class="px-4 py-2">{{ $payment->reference_number ?? 'N/A' }}</td>
                                <td class="px-4 py-2 text-right font-bold text-green-600">₱{{ number_format($payment->amount, 2) }}</td>
                                <td class="px-4 py-2">{{ $payment->user->name }}</td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="text-blue-600 hover:text-blue-800">Print</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-2 text-center text-gray-500">No collections recorded for this date</td>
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