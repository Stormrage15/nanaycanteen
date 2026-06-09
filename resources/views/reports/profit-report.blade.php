@extends('layouts.app')

@section('title', 'Real Profit Report')

@section('content')
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Real Profit Report</h2>
                    <button onclick="window.print()" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded">
                        🖨️ Print Report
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
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Generate Report</button>
                    </div>
                </form>
                
                <!-- Summary Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                    <div class="bg-blue-50 p-4 rounded">
                        <p class="text-sm text-gray-600">Total Cash Sales</p>
                        <p class="text-xl font-bold text-blue-700">₱{{ number_format($totalCashSales, 2) }}</p>
                    </div>
                    <div class="bg-purple-50 p-4 rounded">
                        <p class="text-sm text-gray-600">Collected Credit Sales</p>
                        <p class="text-xl font-bold text-purple-700">₱{{ number_format($totalCollectedCredit, 2) }}</p>
                    </div>
                    <div class="bg-gray-50 p-4 rounded">
                        <p class="text-sm text-gray-600">Total Investment</p>
                        <p class="text-xl font-bold text-gray-700">₱{{ number_format($totalInvestment, 2) }}</p>
                    </div>
                    <div class="bg-green-50 p-4 rounded">
                        <p class="text-sm text-gray-600">Real Profit</p>
                        <p class="text-2xl font-bold text-green-700">₱{{ number_format($realProfit, 2) }}</p>
                    </div>
                </div>
                
                <!-- Formula Explanation -->
                <div class="bg-gray-100 p-4 rounded mb-6">
                    <h4 class="font-bold mb-2">Formula:</h4>
                    <p class="text-sm">Real Profit = (Cash Sales + Collected Credit Sales) - Total Investment Cost (Puhunan)</p>
                    <p class="text-sm text-gray-600 mt-1">Note: Uncollected credit sales are NOT included in real profit calculation.</p>
                </div>
                
                <!-- Sales by Category -->
                <h3 class="text-lg font-bold mb-4">Sales Breakdown by Category</h3>
                
                @foreach($salesByCategory as $category => $items)
                <div class="mb-6">
                    <h4 class="font-bold bg-gray-200 p-2 capitalize">{{ str_replace('_', ' ', $category) }}</h4>
                    <table class="min-w-full mt-2">
                        <thead>
                            <tr class="border-b">
                                <th class="text-left py-2">Product</th>
                                <th class="text-right py-2">Quantity Sold</th>
                                <th class="text-right py-2">Revenue</th>
                                <th class="text-right py-2">Cost</th>
                                <th class="text-right py-2">Profit</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($items as $productName => $data)
                            <tr class="border-b">
                                <td class="py-2">{{ $productName }}</td>
                                <td class="py-2 text-right">{{ number_format($data['quantity'], 2) }}</td>
                                <td class="py-2 text-right">₱{{ number_format($data['revenue'], 2) }}</td>
                                <td class="py-2 text-right">₱{{ number_format($data['cost'], 2) }}</td>
                                <td class="py-2 text-right text-green-600">₱{{ number_format($data['profit'], 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection