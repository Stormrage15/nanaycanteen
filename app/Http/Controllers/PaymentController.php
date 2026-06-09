<?php

namespace App\Http\Controllers;

use App\Models\CreditSale;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['creditSale.customer', 'user']);
        
        if ($request->filled('start_date')) {
            $query->whereDate('payment_date', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('payment_date', '<=', $request->end_date);
        }
        
        $payments = $query->orderBy('payment_date', 'desc')->paginate(15);
        
        return view('payments.index', compact('payments'));
    }
    
    public function create(Request $request)
    {
        $creditSale = null;
        if ($request->has('credit_sale_id')) {
            $creditSale = CreditSale::with('customer')->find($request->credit_sale_id);
        }
        
        $unpaidCreditSales = CreditSale::with('customer')
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->orderBy('due_date')
            ->get();
        
        return view('payments.create', compact('unpaidCreditSales', 'creditSale'));
    }
    
    public function getCreditSaleDetails(CreditSale $creditSale)
    {
        $remainingBalance = $creditSale->remaining_balance;
        
        return response()->json([
            'customer_name' => $creditSale->customer->name,
            'total_amount' => $creditSale->total_amount,
            'paid_amount' => $creditSale->paid_amount,
            'remaining_balance' => $remainingBalance,
            'due_date' => $creditSale->due_date->format('Y-m-d'),
            'status' => $creditSale->status,
        ]);
    }
    
    public function store(Request $request)
{
    $request->validate([
        'credit_sale_id' => 'required|exists:credit_sales,id',
        'amount' => 'required|numeric|min:0.01',
        'payment_date' => 'required|date',
        'reference_number' => 'nullable|string|max:100',
        'notes' => 'nullable|string',
    ]);
    
    DB::beginTransaction();
    
    try {
        $creditSale = CreditSale::findOrFail($request->credit_sale_id);
        $remainingBalance = $creditSale->remaining_balance;
        
        if ($request->amount > $remainingBalance) {
            return back()->with('error', 'Payment amount cannot exceed the remaining balance of ₱' . number_format($remainingBalance, 2));
        }
        
        $payment = Payment::create([
            'credit_sale_id' => $creditSale->id,
            'user_id' => auth()->id(),
            'payment_date' => $request->payment_date,
            'amount' => $request->amount,
            'reference_number' => $request->reference_number,
            'notes' => $request->notes,
        ]);
        
        $creditSale->paid_amount += $request->amount;
        $creditSale->updateStatus();
        
        DB::commit();
        
        // THIS IS THE FIX - Redirect to index, NOT receipt
        return redirect()->route('payments.index')
            ->with('success', 'Payment recorded successfully!');
        
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Failed to record payment: ' . $e->getMessage());
    }
}
    
    public function receipt(Payment $payment)
    {
        $payment->load('creditSale.customer', 'user');
        $receiptNo = 'PAY-' . str_pad($payment->id, 6, '0', STR_PAD_LEFT);
        $remainingBalance = $payment->creditSale->remaining_balance;
        
        return view('payments.receipt', compact('payment', 'receiptNo', 'remainingBalance'));
    }
}