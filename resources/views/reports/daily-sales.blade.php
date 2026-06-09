@extends('layouts.app')

@section('title', 'Daily Sales Report')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Daily Sales Report</h2>
                    <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
    🖨️ Print Report
</button>
                </div>
                
                <form method="GET" class="mb-6 flex gap-4 items-end">
                    <div>
                        <label class="block text-sm font-bold mb-1">Select Date</label>
                        <input type="date" name="date" value="{{ $date }}" class="px-3 py-2 border rounded-md">
                    </div>
                    <div>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">View Report</button>
                        <a href="{{ route('reports.daily-sales') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded ml-2">Today</a>
                    </div>
                </form>
                
                <div class="border-t pt-4">
                    <div class="text-center mb-6">
                        <h3 class="text-xl font-bold">NANAY CANTEEN</h3>
                        <p class="text-gray-600">Camp Efigenio C. Navarro, Brgy. Suqui, Calapan City</p>
                        <p class="text-gray-600">Daily Sales Report for {{ date('F d, Y', strtotime($date)) }}</p>
                    </div>
                    
                    <!-- Cash Sales Section -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold bg-gray-200 p-2">CASH SALES</h4>
                        <table class="min-w-full mt-2">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">Time</th>
                                    <th class="text-left py-2">Cashier</th>
                                    <th class="text-right py-2">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($cashSales as $sale)
                                <tr class="border-b">
                                    <td class="py-2">{{ $sale->created_at->format('h:i A') }}</td>
                                    <td class="py-2">{{ $sale->user->name }}</td>
                                    <td class="py-2 text-right">₱{{ number_format($sale->total_amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="py-2 text-center text-gray-500">No cash sales for this date</td>
                                </tr>
                                @endforelse
                                <tr class="border-t font-bold">
                                    <td colspan="2" class="py-2">Total Cash Sales:</td>
                                    <td class="py-2 text-right">₱{{ number_format($totalCash, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Credit Sales Section -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold bg-gray-200 p-2">CREDIT SALES (UTANG)</h4>
                        <table class="min-w-full mt-2">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">Time</th>
                                    <th class="text-left py-2">Customer</th>
                                    <th class="text-left py-2">Due Date</th>
                                    <th class="text-right py-2">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($creditSales as $sale)
                                <tr class="border-b">
                                    <td class="py-2">{{ $sale->created_at->format('h:i A') }}</td>
                                    <td class="py-2">{{ $sale->customer->name }}</td>
                                    <td class="py-2">{{ $sale->due_date->format('M d, Y') }}</td>
                                    <td class="py-2 text-right">₱{{ number_format($sale->total_amount, 2) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="py-2 text-center text-gray-500">No credit sales for this date</td>
                                </tr>
                                @endforelse
                                <tr class="border-t font-bold">
                                    <td colspan="3" class="py-2">Total Credit Sales:</td>
                                    <td class="py-2 text-right">₱{{ number_format($totalCredit, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Collections Section -->
                    <div class="mb-6">
                        <h4 class="text-lg font-bold bg-gray-200 p-2">COLLECTIONS</h4>
                        <table class="min-w-full mt-2">
                            <thead>
                                <tr class="border-b">
                                    <th class="text-left py-2">Time</th>
                                    <th class="text-left py-2">Customer</th>
                                    <th class="text-right py-2">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-t font-bold">
                                    <td colspan="2" class="py-2">Total Collections:</td>
                                    <td class="py-2 text-right">₱{{ number_format($collectedCredit, 2) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <!-- Summary -->
                    <div class="bg-gray-100 p-4 mt-4">
                        <table class="w-full">
                            <tr class="border-b">
                                <td class="py-2 font-bold">Total Sales (Cash + Credit):</td>
                                <td class="py-2 text-right font-bold">₱{{ number_format($totalSales, 2) }}</td>
                            </tr>
                            <tr>
                                <td class="py-2 font-bold">Total Collections Received:</td>
                                <td class="py-2 text-right font-bold text-green-600">₱{{ number_format($collectedCredit, 2) }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .sm\\:rounded-lg {
            box-shadow: none !important;
        }
        button, form {
            display: none !important;
        }
        body {
            padding: 0;
            margin: 0;
        }
    }
</style>
@endsection