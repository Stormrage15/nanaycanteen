<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = Customer::query();
        
        // Search functionality
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('contact_number', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
        }
        
        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        $customers = $query->orderBy('name')->paginate(10);
        
        return view('customers.index', compact('customers'));
    }
    
    public function create()
    {
        return view('customers.create');
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:individual,office',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'credit_limit' => 'required|numeric|min:0',
            'payday_schedule' => 'required|in:twice_monthly,weekly,custom',
            'custom_payday' => 'required_if:payday_schedule,custom|nullable|integer|between:1,31',
            'address' => 'nullable|string',
        ]);
        
        Customer::create($validated);
        
        return redirect()->route('customers.index')
            ->with('success', 'Customer created successfully.');
    }
    
    public function show(Customer $customer)
    {
        $creditSales = $customer->creditSales()
            ->with('items.product')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        $payments = $customer->creditSales()
            ->with('payments')
            ->get()
            ->pluck('payments')
            ->flatten();
        
        $outstandingBalance = $customer->outstanding_balance;
        
        return view('customers.show', compact('customer', 'creditSales', 'payments', 'outstandingBalance'));
    }
    
    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }
    
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:individual,office',
            'contact_number' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:255',
            'credit_limit' => 'required|numeric|min:0',
            'payday_schedule' => 'required|in:twice_monthly,weekly,custom',
            'custom_payday' => 'required_if:payday_schedule,custom|nullable|integer|between:1,31',
            'address' => 'nullable|string',
            'is_active' => 'boolean',
        ]);
        
        $customer->update($validated);
        
        return redirect()->route('customers.index')
            ->with('success', 'Customer updated successfully.');
    }
    
    public function destroy(Customer $customer)
    {
        // Check if customer has transactions
        if ($customer->creditSales()->count() > 0) {
            return redirect()->route('customers.index')
                ->with('error', 'Cannot delete customer with existing credit sales.');
        }
        
        $customer->delete();
        
        return redirect()->route('customers.index')
            ->with('success', 'Customer deleted successfully.');
    }
}