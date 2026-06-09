@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="py-4 sm:py-6 md:py-8 lg:py-12">
    <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-6">
        <!-- Stats Cards - Mobile Optimized -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 mb-4 sm:mb-6">
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 bg-green-100 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-8 md:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-2 sm:ml-3 md:ml-4">
                        <p class="text-gray-500 text-xs sm:text-sm">Today's Cash Sales</p>
                        <p class="text-base sm:text-xl md:text-2xl font-bold">₱{{ number_format($todayCashSales, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 bg-blue-100 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-8 md:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                    </div>
                    <div class="ml-2 sm:ml-3 md:ml-4">
                        <p class="text-gray-500 text-xs sm:text-sm">Today's Credit Sales</p>
                        <p class="text-base sm:text-xl md:text-2xl font-bold">₱{{ number_format($todayCreditSales, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 bg-yellow-100 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-8 md:h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-2 sm:ml-3 md:ml-4">
                        <p class="text-gray-500 text-xs sm:text-sm">Total Outstanding</p>
                        <p class="text-base sm:text-xl md:text-2xl font-bold">₱{{ number_format($totalOutstanding, 2) }}</p>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6">
                <div class="flex items-center">
                    <div class="p-2 sm:p-3 bg-purple-100 rounded-full">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 md:w-8 md:h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-2 sm:ml-3 md:ml-4">
                        <p class="text-gray-500 text-xs sm:text-sm">Monthly Collections</p>
                        <p class="text-base sm:text-xl md:text-2xl font-bold">₱{{ number_format($monthlyCollections, 2) }}</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Chart Section - Mobile Scrollable -->
        <div class="bg-white rounded-lg shadow mb-4 sm:mb-6 overflow-x-auto">
            <div class="p-3 sm:p-4 md:p-6" style="min-width: 300px;">
                <h3 class="text-base sm:text-lg font-semibold mb-3 sm:mb-4">Last 7 Days Overview</h3>
                <canvas id="salesChart" height="100"></canvas>
            </div>
        </div>
        
        <!-- Recent Transactions - Mobile Stack Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 sm:gap-6">
            <!-- Recent Credit Sales -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-3 sm:p-4 md:p-6">
                    <h3 class="text-base sm:text-lg font-semibold mb-3 sm:mb-4">Recent Credit Sales</h3>
                    <div class="space-y-2 sm:space-y-3">
                        @forelse($recentCreditSales as $sale)
                            <div class="flex justify-between items-center border-b pb-2">
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-sm sm:text-base truncate">{{ $sale->customer->name }}</p>
                                    <p class="text-xs sm:text-sm text-gray-500">{{ date('M d, Y', strtotime($sale->sale_date)) }}</p>
                                </div>
                                <div class="text-right ml-2">
                                    <p class="font-bold text-sm sm:text-base">₱{{ number_format($sale->total_amount, 2) }}</p>
                                    <p class="text-xs {{ $sale->status == 'unpaid' ? 'text-red-500' : ($sale->status == 'partially_paid' ? 'text-yellow-500' : 'text-green-500') }}">
                                        {{ ucfirst($sale->status) }}
                                    </p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-2">No recent credit sales</p>
                        @endforelse
                    </div>
                </div>
            </div>
            
            <!-- Recent Payments -->
            <div class="bg-white rounded-lg shadow">
                <div class="p-3 sm:p-4 md:p-6">
                    <h3 class="text-base sm:text-lg font-semibold mb-3 sm:mb-4">Recent Payments</h3>
                    <div class="space-y-2 sm:space-y-3">
                        @forelse($recentPayments as $payment)
                            <div class="flex justify-between items-center border-b pb-2">
                                <div class="flex-1 min-w-0">
                                    <p class="font-medium text-sm sm:text-base truncate">{{ $payment->creditSale->customer->name }}</p>
                                    <p class="text-xs sm:text-sm text-gray-500">{{ date('M d, Y', strtotime($payment->payment_date)) }}</p>
                                </div>
                                <div class="text-right ml-2">
                                    <p class="font-bold text-sm sm:text-base text-green-600">+₱{{ number_format($payment->amount, 2) }}</p>
                                    <p class="text-xs text-gray-500">Ref: {{ $payment->reference_number ?: 'N/A' }}</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-gray-500 text-sm text-center py-2">No recent payments</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Quick Stats - Mobile Responsive -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 md:gap-6 mt-4 sm:mt-6">
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-blue-600">{{ $totalCustomers }}</p>
                <p class="text-xs sm:text-sm text-gray-500">Active Customers</p>
            </div>
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6 text-center">
                <p class="text-2xl sm:text-3xl font-bold text-green-600">{{ $totalProducts }}</p>
                <p class="text-xs sm:text-sm text-gray-500">Active Products</p>
            </div>
            <div class="bg-white rounded-lg shadow p-3 sm:p-4 md:p-6 text-center">
                <p class="text-base sm:text-lg md:text-xl font-bold text-purple-600 truncate">{{ $mostActiveCustomer ? $mostActiveCustomer->name : 'N/A' }}</p>
                <p class="text-xs sm:text-sm text-gray-500">Most Active Customer</p>
                @if($mostActiveCustomer)
                    <p class="text-xs text-red-500 mt-1">₱{{ number_format($mostActiveCustomer->total_outstanding, 2) }} outstanding</p>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    const chartData = @json($chartData);
    
    // Make chart responsive
    let chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: chartData.map(d => d.date),
            datasets: [
                {
                    label: 'Cash Sales',
                    data: chartData.map(d => d.cash_sales),
                    borderColor: 'rgb(34, 197, 94)',
                    backgroundColor: 'rgba(34, 197, 94, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5
                },
                {
                    label: 'Credit Sales',
                    data: chartData.map(d => d.credit_sales),
                    borderColor: 'rgb(59, 130, 246)',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5
                },
                {
                    label: 'Collections',
                    data: chartData.map(d => d.collections),
                    borderColor: 'rgb(168, 85, 247)',
                    backgroundColor: 'rgba(168, 85, 247, 0.1)',
                    tension: 0.4,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { 
                    position: 'top',
                    labels: {
                        boxWidth: 10,
                        font: { size: 10 }
                    }
                },
                tooltip: {
                    bodyFont: { size: 11 }
                }
            },
            scales: {
                y: {
                    ticks: {
                        callback: function(value) {
                            return '₱' + value.toLocaleString();
                        },
                        font: { size: 10 }
                    }
                },
                x: {
                    ticks: {
                        font: { size: 10 }
                    }
                }
            }
        }
    });
    
    // Resize chart on window resize
    window.addEventListener('resize', function() {
        chart.resize();
    });
</script>
@endsection