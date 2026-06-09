@extends('layouts.app')

@section('title', 'Record Payment')

@section('content')
<div class="py-12">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-6">Record Customer Payment</h2>
                
                <form method="POST" action="{{ route('payments.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Credit Sale *</label>
                        <select name="credit_sale_id" id="credit_sale_id" required class="w-full px-3 py-2 border rounded-md">
                            <option value="">Select Credit Sale</option>
                            @foreach($unpaidCreditSales as $sale)
                                <option value="{{ $sale->id }}" 
                                    {{ $creditSale && $creditSale->id == $sale->id ? 'selected' : '' }}
                                    data-customer="{{ $sale->customer->name }}"
                                    data-total="{{ $sale->total_amount }}"
                                    data-paid="{{ $sale->paid_amount }}"
                                    data-balance="{{ $sale->remaining_balance }}">
                                    {{ $sale->customer->name }} - ₱{{ number_format($sale->remaining_balance, 2) }} remaining (Due: {{ $sale->due_date->format('M d, Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div id="sale-details" class="bg-gray-100 p-4 rounded mb-4 hidden">
                        <div class="grid grid-cols-2 gap-4">
                            <div><span class="font-bold">Customer:</span> <span id="customer-name">-</span></div>
                            <div><span class="font-bold">Total Amount:</span> ₱<span id="total-amount">0</span></div>
                            <div><span class="font-bold">Already Paid:</span> ₱<span id="paid-amount">0</span></div>
                            <div><span class="font-bold">Remaining Balance:</span> ₱<span id="remaining-balance">0</span></div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Payment Amount *</label>
                        <input type="number" name="amount" id="amount" step="0.01" min="0.01" required
                               class="w-full px-3 py-2 border rounded-md" placeholder="Enter amount">
                        <p id="amount-warning" class="text-red-500 text-xs mt-1 hidden"></p>
                        <p id="amount-hint" class="text-gray-500 text-xs mt-1"></p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Payment Date *</label>
                        <input type="date" name="payment_date" value="{{ date('Y-m-d') }}" required
                               class="w-full px-3 py-2 border rounded-md">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Reference Number (Optional)</label>
                        <input type="text" name="reference_number" placeholder="OR Number / Reference"
                               class="w-full px-3 py-2 border rounded-md">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-md" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('payments.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" id="submitBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Record Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let maxAmount = 0;
    
    document.getElementById('credit_sale_id').addEventListener('change', function() {
        const select = this;
        const selectedOption = select.options[select.selectedIndex];
        const saleId = select.value;
        
        if (!saleId) {
            document.getElementById('sale-details').classList.add('hidden');
            document.getElementById('amount').value = '';
            document.getElementById('amount').disabled = true;
            document.getElementById('amount-warning').classList.add('hidden');
            document.getElementById('amount-hint').innerHTML = '';
            document.getElementById('submitBtn').disabled = true;
            return;
        }
        
        // Get data from the selected option's dataset
        const customerName = selectedOption.dataset.customer;
        const totalAmount = parseFloat(selectedOption.dataset.total) || 0;
        const paidAmount = parseFloat(selectedOption.dataset.paid) || 0;
        const remainingBalance = parseFloat(selectedOption.dataset.balance) || 0;
        
        // Update display
        document.getElementById('customer-name').textContent = customerName;
        document.getElementById('total-amount').textContent = totalAmount.toFixed(2);
        document.getElementById('paid-amount').textContent = paidAmount.toFixed(2);
        document.getElementById('remaining-balance').textContent = remainingBalance.toFixed(2);
        document.getElementById('sale-details').classList.remove('hidden');
        
        // Set max amount and enable input
        maxAmount = remainingBalance;
        const amountInput = document.getElementById('amount');
        amountInput.disabled = false;
        amountInput.max = maxAmount;
        amountInput.placeholder = `Enter amount (Max: ₱${maxAmount.toFixed(2)})`;
        document.getElementById('amount-hint').innerHTML = `Maximum payment allowed: ₱${maxAmount.toFixed(2)}`;
        
        // Clear previous value
        amountInput.value = '';
        document.getElementById('amount-warning').classList.add('hidden');
        document.getElementById('submitBtn').disabled = true;
        
        // Set focus on amount input
        amountInput.focus();
    });
    
    document.getElementById('amount').addEventListener('input', function() {
        const amount = parseFloat(this.value) || 0;
        const warning = document.getElementById('amount-warning');
        const submitBtn = document.getElementById('submitBtn');
        
        console.log('Amount entered:', amount, 'Max allowed:', maxAmount); // Debug
        
        if (amount <= 0) {
            warning.textContent = 'Payment amount must be greater than 0';
            warning.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50');
        } else if (amount > maxAmount) {
            warning.textContent = `Payment amount cannot exceed remaining balance of ₱${maxAmount.toFixed(2)}`;
            warning.classList.remove('hidden');
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50');
        } else {
            warning.classList.add('hidden');
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50');
        }
    });
    
    // Trigger change on page load if a sale is pre-selected
    if (document.getElementById('credit_sale_id').value) {
        document.getElementById('credit_sale_id').dispatchEvent(new Event('change'));
    }
</script>
@endsection