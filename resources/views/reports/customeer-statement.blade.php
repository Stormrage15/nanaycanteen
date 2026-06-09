@extends('layouts.app')

@section('title', 'Customer Statement - ' . $customer->name)

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Statement of Account</h2>
                    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        🖨️ Print Statement
                    </button>
                </div>
                
                <form method="GET" class="mb-6 flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-bold mb-1">Start Date</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">End Date</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update</button>
                        <a href="{{ route('reports.customer-statement', $customer) }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
                    </div>
                </form>
                
                <!-- Customer Info -->
                <div class="bg-gray-100 p-4 rounded mb-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Customer Name</p>
                            <p class="font-bold">{{ $customer->name }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Customer Type</p>
                            <p class="font-bold capitalize">{{ $customer->type }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Contact</p>
                            <p class="font-bold">{{ $customer->contact_number ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Current Balance</p>
                            <p class="font-bold text-red-600">₱{{ number_format($currentBalance, 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Statement Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Date</th>
                                <th class="px-4 py-2 text-left">Transaction Type</th>
                                <th class="px-4 py-2 text-left">Reference</th>
                                <th class="px-4 py-2 text-right">Debit (Purchase)</th>
                                <th class="px-4 py-2 text-right">Credit (Payment)</th>
                                <th class="px-4 py-2 text-right">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ date('M d, Y', strtotime($transaction['date'])) }}</td>
                                <td class="px-4 py-2">
                                    @if($transaction['type'] == 'Credit Sale')
                                        <span class="text-red-600">Credit Sale (Utang)</span>
                                    @else
                                        <span class="text-green-600">Payment</span>
                                    @endif
                                </td>
                                <td class="px-4 py-2">{{ $transaction['reference'] }}</td>
                                <td class="px-4 py-2 text-right">{{ $transaction['debit'] > 0 ? '₱'.number_format($transaction['debit'], 2) : '-' }}</td>
                                <td class="px-4 py-2 text-right">{{ $transaction['credit'] > 0 ? '₱'.number_format($transaction['credit'], 2) : '-' }}</td>
                                <td class="px-4 py-2 text-right font-bold">₱{{ number_format($transaction['balance'], 2) }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-2 text-center text-gray-500">No transactions found</td>
                            </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-100 font-bold">
                                <td colspan="5" class="px-4 py-2 text-right">CURRENT OUTSTANDING BALANCE:</td>
                                <td class="px-4 py-2 text-right text-red-600">₱{{ number_format($currentBalance, 2) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsectionx