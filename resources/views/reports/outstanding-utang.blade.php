@extends('layouts.app')

@section('title', 'Outstanding Utang Report')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Outstanding Utang Report</h2>
                    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        🖨️ Print Report
                    </button>
                </div>
                
                <form method="GET" class="mb-6 flex gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Search customer..." value="{{ request('search') }}" class="w-full px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Search</button>
                        <a href="{{ route('reports.outstanding-utang') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Reset</a>
                    </div>
                </form>
                
                <div class="bg-yellow-50 p-4 rounded mb-4">
                    <p class="text-lg font-bold">Total Outstanding Balance: ₱{{ number_format($totalOutstanding, 2) }}</p>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="px-4 py-2 text-left">Customer Name</th>
                                <th class="px-4 py-2 text-left">Type</th>
                                <th class="px-4 py-2 text-right">Credit Limit</th>
                                <th class="px-4 py-2 text-right">Outstanding Balance</th>
                                <th class="px-4 py-2 text-right">Remaining Credit</th>
                                <th class="px-4 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($customers as $customer)
                            <tr class="border-b">
                                <td class="px-4 py-2 font-medium">{{ $customer->name }}</td>
                                <td class="px-4 py-2 capitalize">{{ $customer->type }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($customer->credit_limit, 2) }}</td>
                                <td class="px-4 py-2 text-right text-red-600 font-bold">₱{{ number_format($customer->outstanding_balance, 2) }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($customer->credit_limit - $customer->outstanding_balance, 2) }}</td>
                                <td class="px-4 py-2 text-center">
                                    <a href="{{ route('reports.customer-statement', $customer) }}" class="text-blue-600 hover:text-blue-800 text-sm">View Statement</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="px-4 py-2 text-center text-gray-500">No customers with outstanding balance</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        button, form {
            display: none !important;
        }
        .bg-yellow-50 {
            background-color: #fef3c7 !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .bg-gray-200 {
            background-color: #e5e7eb !important;
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }
</style>
@endsection