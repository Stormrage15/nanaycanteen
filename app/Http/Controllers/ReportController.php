<?php

namespace App\Http\Controllers;

use App\Models\CashSale;
use App\Models\CreditSale;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function dailySales(Request $request)
    {
        $date = $request->date ?: now()->toDateString();
        
        $cashSales = CashSale::with('items.product')
            ->whereDate('sale_date', $date)
            ->get();
        
        $creditSales = CreditSale::with('items.product', 'customer')
            ->whereDate('sale_date', $date)
            ->get();
        
        $totalCash = $cashSales->sum('total_amount');
        $totalCredit = $creditSales->sum('total_amount');
        $totalSales = $totalCash + $totalCredit;
        
        $collectedCredit = Payment::whereDate('payment_date', $date)->sum('amount');
        
        return view('reports.daily-sales', compact(
            'date', 'cashSales', 'creditSales', 
            'totalCash', 'totalCredit', 'totalSales', 'collectedCredit'
        ));
    }
    
    public function outstandingUtang(Request $request)
    {
        $query = Customer::with(['creditSales' => function($q) {
            $q->whereIn('status', ['unpaid', 'partially_paid']);
        }]);
        
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        $customers = $query->orderBy('name')->get();
        
        $customers = $customers->filter(function($customer) {
            return $customer->outstanding_balance > 0;
        });
        
        $totalOutstanding = $customers->sum('outstanding_balance');
        
        return view('reports.outstanding-utang', compact('customers', 'totalOutstanding'));
    }
    
    public function agingReport(Request $request)
    {
        $today = now();
        
        $aging = [
            'less_than_30' => 0,
            'thirty_to_sixty' => 0,
            'more_than_sixty' => 0,
        ];
        
        $overdueSales = CreditSale::with('customer')
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->where('due_date', '<', $today)
            ->get();
        
        foreach ($overdueSales as $sale) {
            $daysOverdue = $today->diffInDays($sale->due_date);
            $remaining = $sale->remaining_balance;
            
            if ($daysOverdue <= 30) {
                $aging['less_than_30'] += $remaining;
            } elseif ($daysOverdue <= 60) {
                $aging['thirty_to_sixty'] += $remaining;
            } else {
                $aging['more_than_sixty'] += $remaining;
            }
        }
        
        return view('reports.aging-report', compact('overdueSales', 'aging'));
    }
    
    public function profitReport(Request $request)
    {
        $startDate = $request->start_date ?: now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?: now()->toDateString();
        
        // Cash sales collected
        $cashSales = CashSale::whereBetween('sale_date', [$startDate, $endDate])->get();
        $totalCashSales = $cashSales->sum('total_amount');
        
        // Calculate investment for cash sales
        $cashInvestment = 0;
        foreach ($cashSales as $sale) {
            foreach ($sale->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $cashInvestment += $product->investment_cost * $item->quantity;
                }
            }
        }
        
        // Credit sales collected
        $collectedPayments = Payment::with('creditSale')
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->get();
        
        $totalCollectedCredit = $collectedPayments->sum('amount');
        
        // Calculate investment for collected credit sales
        $creditInvestment = 0;
        foreach ($collectedPayments as $payment) {
            $sale = $payment->creditSale;
            if ($sale) {
                foreach ($sale->items as $item) {
                    $product = Product::find($item->product_id);
                    if ($product) {
                        $ratio = $payment->amount / $sale->total_amount;
                        $creditInvestment += ($product->investment_cost * $item->quantity) * $ratio;
                    }
                }
            }
        }
        
        $totalInvestment = $cashInvestment + $creditInvestment;
        $totalCollected = $totalCashSales + $totalCollectedCredit;
        $realProfit = $totalCollected - $totalInvestment;
        
        // Sales by category
        $salesByCategory = [];
        $products = Product::all();
        
        foreach ($products as $product) {
            $quantitySold = 0;
            
            // From cash sales
            foreach ($cashSales as $sale) {
                foreach ($sale->items as $item) {
                    if ($item->product_id == $product->id) {
                        $quantitySold += $item->quantity;
                    }
                }
            }
            
            // From collected credit sales
            foreach ($collectedPayments as $payment) {
                $sale = $payment->creditSale;
                if ($sale) {
                    foreach ($sale->items as $item) {
                        if ($item->product_id == $product->id) {
                            $ratio = $payment->amount / $sale->total_amount;
                            $quantitySold += $item->quantity * $ratio;
                        }
                    }
                }
            }
            
            if ($quantitySold > 0) {
                $salesByCategory[$product->category][$product->name] = [
                    'quantity' => round($quantitySold, 2),
                    'revenue' => $product->selling_price * $quantitySold,
                    'cost' => $product->investment_cost * $quantitySold,
                    'profit' => ($product->selling_price - $product->investment_cost) * $quantitySold,
                ];
            }
        }
        
        return view('reports.profit-report', compact(
            'startDate', 'endDate', 'totalCashSales', 'totalCollectedCredit',
            'totalCollected', 'totalInvestment', 'realProfit', 'salesByCategory'
        ));
    }
    
    public function collectionReport(Request $request)
    {
        $payday = $request->payday_date ?: now()->toDateString();
        
        $payments = Payment::with(['creditSale.customer', 'user'])
            ->whereDate('payment_date', $payday)
            ->get();
        
        $totalCollected = $payments->sum('amount');
        $collectionsByCustomer = $payments->groupBy(function($payment) {
            return $payment->creditSale->customer->id;
        })->map(function($group) {
            $customer = $group->first()->creditSale->customer;
            return [
                'customer' => $customer,
                'total' => $group->sum('amount'),
                'payments' => $group,
            ];
        });
        
        return view('reports.collection-report', compact(
            'payday', 'payments', 'totalCollected', 'collectionsByCustomer'
        ));
    }
    
    public function customerStatement(Customer $customer, Request $request)
    {
        $startDate = $request->start_date ?: now()->subMonths(3)->toDateString();
        $endDate = $request->end_date ?: now()->toDateString();
        
        $creditSales = $customer->creditSales()
            ->with('items.product')
            ->whereBetween('sale_date', [$startDate, $endDate])
            ->orderBy('sale_date')
            ->get();
        
        $payments = Payment::with('creditSale')
            ->whereHas('creditSale', function($q) use ($customer) {
                $q->where('customer_id', $customer->id);
            })
            ->whereBetween('payment_date', [$startDate, $endDate])
            ->orderBy('payment_date')
            ->get();
        
        $transactions = collect();
        
        foreach ($creditSales as $sale) {
            $transactions->push([
                'date' => $sale->sale_date,
                'type' => 'Credit Sale',
                'reference' => 'CS-' . $sale->id,
                'debit' => $sale->total_amount,
                'credit' => 0,
                'balance' => 0,
            ]);
        }
        
        foreach ($payments as $payment) {
            $transactions->push([
                'date' => $payment->payment_date,
                'type' => 'Payment',
                'reference' => 'PAY-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT),
                'debit' => 0,
                'credit' => $payment->amount,
                'balance' => 0,
            ]);
        }
        
        $transactions = $transactions->sortBy('date');
        
        $runningBalance = 0;
        foreach ($transactions as $transaction) {
            $runningBalance += $transaction['debit'] - $transaction['credit'];
            $transaction['balance'] = $runningBalance;
        }
        
        $currentBalance = $runningBalance;
        
        return view('reports.customer-statement', compact(
            'customer', 'transactions', 'startDate', 'endDate', 'currentBalance'
        ));
    }
}