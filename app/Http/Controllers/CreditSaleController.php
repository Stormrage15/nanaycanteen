<?php

namespace App\Http\Controllers;

use App\Models\CreditSale;
use App\Models\CreditSaleItem;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CreditSaleController extends Controller
{
    public function index(Request $request)
    {
        $query = CreditSale::with(['customer', 'user']);
        
        if ($request->filled('search')) {
            $query->whereHas('customer', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }
        
        $creditSales = $query->orderBy('created_at', 'desc')->paginate(15);
        
        return view('credit-sales.index', compact('creditSales'));
    }
    
    public function create()
    {
        $customers = Customer::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();
        
        return view('credit-sales.create', compact('customers', 'products'));
    }
    
    public function getCustomerInfo(Customer $customer)
    {
        $outstandingBalance = $customer->outstanding_balance;
        $creditLimit = $customer->credit_limit;
        $remainingCredit = $customer->remaining_credit_limit;
        
        return response()->json([
            'credit_limit' => (float)$creditLimit,
            'outstanding_balance' => (float)$outstandingBalance,
            'remaining_credit' => (float)$remainingCredit,
            'has_limit' => $customer->hasCreditLimit(),
            'payday_schedule' => $customer->payday_schedule,
            'due_date' => $customer->calculateDueDate()->format('Y-m-d'),
        ]);
    }
    
    public function store(Request $request)
{
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'items' => 'required|array|min:1',
        'items.*.product_id' => 'required|exists:products,id',
        'items.*.quantity' => 'required|integer|min:1',
    ]);
    
    $customer = Customer::find($request->customer_id);
    
    DB::beginTransaction();
    
    try {
        $totalAmount = 0;
        $saleItems = [];
        
        foreach ($request->items as $item) {
            $product = Product::find($item['product_id']);
            $subtotal = $product->selling_price * $item['quantity'];
            $totalAmount += $subtotal;
            
            $saleItems[] = [
                'product_id' => $product->id,
                'quantity' => $item['quantity'],
                'price' => $product->selling_price,
                'total' => $subtotal,
            ];
        }
        
        if ($customer->credit_limit > 0) {
            $newOutstanding = $customer->outstanding_balance + $totalAmount;
            if ($newOutstanding > $customer->credit_limit) {
                DB::rollBack();
                return back()->with('error', 'Exceeds credit limit');
            }
        }
        
        $dueDate = $customer->calculateDueDate();
        
        $creditSale = CreditSale::create([
            'customer_id' => $customer->id,
            'user_id' => auth()->id(),
            'sale_date' => now(),
            'due_date' => $dueDate,
            'total_amount' => $totalAmount,
            'paid_amount' => 0,
            'status' => 'unpaid',
            'notes' => $request->notes,
        ]);
        
        foreach ($saleItems as $item) {
            $item['credit_sale_id'] = $creditSale->id;
            CreditSaleItem::create($item);
        }
        
        DB::commit();
        
        $schedule = ucfirst(str_replace('_', ' ', $customer->payday_schedule));
        return redirect()->route('credit-sales.index')
            ->with('success', "Credit sale recorded. Due date: {$dueDate->format('M d, Y')} ({$schedule} payday)");
            
    } catch (\Exception $e) {
        DB::rollBack();
        return back()->with('error', 'Failed: ' . $e->getMessage());
    }
}
    
    public function show(CreditSale $creditSale)
    {
        $creditSale->load('items.product', 'customer', 'user', 'payments');
        $remainingBalance = $creditSale->remaining_balance;
        
        return view('credit-sales.show', compact('creditSale', 'remainingBalance'));
    }
    
    public function destroy(CreditSale $creditSale)
    {
        if ($creditSale->paid_amount > 0) {
            return back()->with('error', 'Cannot delete credit sale with existing payments.');
        }
        
        $creditSale->delete();
        
        return redirect()->route('credit-sales.index')
            ->with('success', 'Credit sale deleted successfully.');
    }
}