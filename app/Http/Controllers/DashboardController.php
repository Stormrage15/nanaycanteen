<?php

namespace App\Http\Controllers;

use App\Models\CashSale;
use App\Models\CreditSale;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's sales
        $today = now()->toDateString();
        
        $todayCashSales = CashSale::whereDate('sale_date', $today)->sum('total_amount');
        $todayCreditSales = CreditSale::whereDate('sale_date', $today)->sum('total_amount');
        
        // Total outstanding balance
        $totalOutstanding = CreditSale::whereIn('status', ['unpaid', 'partially_paid'])
            ->sum(DB::raw('total_amount - paid_amount'));
        
        // Current month collections
        $currentMonth = now()->startOfMonth();
        $monthlyCollections = Payment::where('payment_date', '>=', $currentMonth)
            ->sum('amount');
        
        // Most active customer (highest outstanding)
        $mostActiveCustomer = Customer::with(['creditSales' => function($q) {
                $q->whereIn('status', ['unpaid', 'partially_paid']);
            }])
            ->get()
            ->map(function($customer) {
                $customer->total_outstanding = $customer->creditSales->sum(function($sale) {
                    return $sale->total_amount - $sale->paid_amount;
                });
                return $customer;
            })
            ->sortByDesc('total_outstanding')
            ->first();
        
        // Statistics
        $totalCustomers = Customer::where('is_active', true)->count();
        $totalProducts = Product::where('is_active', true)->count();
        $totalCashSales = CashSale::whereMonth('sale_date', now()->month)->sum('total_amount');
        $totalCreditSales = CreditSale::whereMonth('sale_date', now()->month)->sum('total_amount');
        
        // Recent transactions
        $recentCreditSales = CreditSale::with('customer')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        $recentPayments = Payment::with('creditSale.customer')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Chart data (last 7 days)
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $chartData[] = [
                'date' => now()->subDays($i)->format('M d'),
                'cash_sales' => CashSale::whereDate('sale_date', $date)->sum('total_amount'),
                'credit_sales' => CreditSale::whereDate('sale_date', $date)->sum('total_amount'),
                'collections' => Payment::whereDate('payment_date', $date)->sum('amount'),
            ];
        }
        
        return view('dashboard', compact(
            'todayCashSales',
            'todayCreditSales',
            'totalOutstanding',
            'monthlyCollections',
            'mostActiveCustomer',
            'totalCustomers',
            'totalProducts',
            'totalCashSales',
            'totalCreditSales',
            'recentCreditSales',
            'recentPayments',
            'chartData'
        ));
    }
}