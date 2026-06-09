@extends('layouts.app')

@section('title', 'New Credit Sale')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-6">New Credit Sale (Utang)</h2>
                
                <form method="POST" action="{{ route('credit-sales.store') }}" id="creditForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Customer *</label>
                        <select name="customer_id" id="customer_id" required class="w-full px-3 py-2 border rounded-md">
                            <option value="">Select Customer</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }} ({{ ucfirst($customer->type) }}) - 
                                    Outstanding: ₱{{ number_format($customer->outstanding_balance, 2) }}
                                    @if($customer->credit_limit > 0)
                                        | Limit: ₱{{ number_format($customer->credit_limit, 2) }}
                                    @else
                                        | No Credit Limit
                                    @endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div id="customer-info" class="bg-gray-100 p-4 rounded mb-4 hidden">
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            <div>
                                <p class="text-sm text-gray-600">Credit Limit</p>
                                <p class="font-bold" id="credit-limit-display">-</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Outstanding Balance</p>
                                <p class="font-bold text-red-600" id="outstanding-display">-</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Remaining Credit</p>
                                <p class="font-bold text-green-600" id="remaining-display">-</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600">Due Date</p>
                                <p class="font-bold" id="due-date-display">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4 mt-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Products</label>
                        <div id="items-container">
                            <div class="item-row flex gap-4 mb-3 items-end">
                                <div class="flex-1">
                                    <select name="items[0][product_id]" class="product-select w-full px-3 py-2 border rounded-md" required>
                                        <option value="">Select Product</option>
                                        @foreach($products as $product)
                                            <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}">
                                                {{ $product->name }} - ₱{{ number_format($product->selling_price, 2) }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="w-32">
                                    <input type="number" name="items[0][quantity]" class="quantity w-full px-3 py-2 border rounded-md" placeholder="Qty" min="1" value="1" required>
                                </div>
                                <div class="w-32">
                                    <span class="item-subtotal block text-right font-bold">₱0.00</span>
                                </div>
                                <button type="button" class="remove-item bg-red-500 text-white px-3 py-2 rounded hidden">Remove</button>
                            </div>
                        </div>
                        <button type="button" id="add-item" class="bg-blue-500 text-white px-4 py-2 rounded mt-2">+ Add Item</button>
                    </div>
                    
                    <div class="mb-4 pt-4 border-t">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="text-sm text-gray-500" id="credit-warning"></p>
                            </div>
                            <p class="text-xl font-bold">Total: ₱<span id="grand-total">0.00</span></p>
                        </div>
                        <input type="hidden" name="total" id="total-input" value="0">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-md" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('credit-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" id="submitBtn" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Record Credit Sale</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let itemCount = 1;
    let currentCustomerData = {
        credit_limit: 0,
        outstanding_balance: 0,
        remaining_credit: 0,
        has_limit: false
    };
    
    // Load customer info from API
    async function loadCustomerInfo() {
        const customerId = document.getElementById('customer_id').value;
        
        if (!customerId) {
            document.getElementById('customer-info').classList.add('hidden');
            document.getElementById('credit-warning').innerHTML = '';
            document.getElementById('submitBtn').disabled = false;
            return;
        }
        
        try {
            const response = await fetch(`/credit-sales/customer/${customerId}/info`);
            const data = await response.json();
            
            currentCustomerData = {
                credit_limit: data.credit_limit,
                outstanding_balance: data.outstanding_balance,
                remaining_credit: data.remaining_credit,
                has_limit: data.has_limit
            };
            
            // Update display
            if (currentCustomerData.has_limit) {
                document.getElementById('credit-limit-display').innerHTML = '₱' + currentCustomerData.credit_limit.toFixed(2);
                document.getElementById('remaining-display').innerHTML = '₱' + currentCustomerData.remaining_credit.toFixed(2);
            } else {
                document.getElementById('credit-limit-display').innerHTML = 'No Limit';
                document.getElementById('remaining-display').innerHTML = 'Unlimited';
            }
            document.getElementById('outstanding-display').innerHTML = '₱' + currentCustomerData.outstanding_balance.toFixed(2);
            document.getElementById('due-date-display').innerHTML = data.due_date;
            
            document.getElementById('customer-info').classList.remove('hidden');
            
            // Re-validate after loading customer
            calculateTotal();
            
        } catch (error) {
            console.error('Error loading customer:', error);
        }
    }
    
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.product-select');
            const selectedOption = select.options[select.selectedIndex];
            const price = selectedOption ? parseFloat(selectedOption.dataset.price) || 0 : 0;
            const qty = parseInt(row.querySelector('.quantity').value) || 0;
            const subtotal = price * qty;
            row.querySelector('.item-subtotal').textContent = '₱' + subtotal.toFixed(2);
            total += subtotal;
        });
        document.getElementById('grand-total').textContent = total.toFixed(2);
        document.getElementById('total-input').value = total;
        validateCreditLimit(total);
    }
    
    function validateCreditLimit(total) {
        const warning = document.getElementById('credit-warning');
        const submitBtn = document.getElementById('submitBtn');
        
        // If no customer selected, allow submission
        if (!document.getElementById('customer_id').value) {
            warning.innerHTML = '';
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            return;
        }
        
        // If customer has no credit limit, always allow
        if (!currentCustomerData.has_limit) {
            warning.innerHTML = '';
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
            return;
        }
        
        // Check if transaction exceeds remaining credit
        const remainingCredit = currentCustomerData.remaining_credit;
        
        if (total > remainingCredit) {
            warning.innerHTML = `<span class="text-red-600">⚠️ This transaction (₱${total.toFixed(2)}) exceeds remaining credit limit (₱${remainingCredit.toFixed(2)})</span>`;
            submitBtn.disabled = true;
            submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
        } else {
            warning.innerHTML = '';
            submitBtn.disabled = false;
            submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
        }
    }
    
    // Event Listeners
    document.getElementById('customer_id').addEventListener('change', loadCustomerInfo);
    
    document.getElementById('add-item').addEventListener('click', function() {
        const container = document.getElementById('items-container');
        const newRow = document.createElement('div');
        newRow.className = 'item-row flex gap-4 mb-3 items-end';
        newRow.innerHTML = `
            <div class="flex-1">
                <select name="items[${itemCount}][product_id]" class="product-select w-full px-3 py-2 border rounded-md" required>
                    <option value="">Select Product</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}">
                            {{ $product->name }} - ₱{{ number_format($product->selling_price, 2) }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-32">
                <input type="number" name="items[${itemCount}][quantity]" class="quantity w-full px-3 py-2 border rounded-md" placeholder="Qty" min="1" value="1" required>
            </div>
            <div class="w-32">
                <span class="item-subtotal block text-right font-bold">₱0.00</span>
            </div>
            <button type="button" class="remove-item bg-red-500 text-white px-3 py-2 rounded">Remove</button>
        `;
        container.appendChild(newRow);
        
        newRow.querySelector('.product-select').addEventListener('change', calculateTotal);
        newRow.querySelector('.quantity').addEventListener('input', calculateTotal);
        newRow.querySelector('.remove-item').addEventListener('click', function() {
            newRow.remove();
            calculateTotal();
        });
        
        itemCount++;
    });
    
    // Initialize event listeners for existing rows
    document.querySelectorAll('.product-select, .quantity').forEach(el => {
        el.addEventListener('change', calculateTotal);
        el.addEventListener('input', calculateTotal);
    });
    
    calculateTotal();
</script>
@endsection