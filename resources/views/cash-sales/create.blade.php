@extends('layouts.app')

@section('title', 'New Cash Sale')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <h2 class="text-2xl font-bold mb-6">New Cash Sale</h2>
                
                <form method="POST" action="{{ route('cash-sales.store') }}" id="saleForm">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Select Products</label>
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
                        <div class="flex justify-end">
                            <p class="text-xl font-bold">Total: ₱<span id="grand-total">0.00</span></p>
                        </div>
                        <input type="hidden" name="total" id="total-input" value="0">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">Notes</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border rounded-md" placeholder="Optional notes..."></textarea>
                    </div>
                    
                    <div class="flex justify-end gap-2 mt-6">
                        <a href="{{ route('cash-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">Cancel</a>
                        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Complete Sale</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let itemCount = 1;
    
    function calculateTotal() {
        let total = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const price = row.querySelector('.product-select').selectedOptions[0]?.dataset?.price || 0;
            const qty = row.querySelector('.quantity').value || 0;
            const subtotal = price * qty;
            row.querySelector('.item-subtotal').textContent = '₱' + subtotal.toFixed(2);
            total += subtotal;
        });
        document.getElementById('grand-total').textContent = total.toFixed(2);
        document.getElementById('total-input').value = total;
    }
    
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
    
    document.querySelectorAll('.product-select, .quantity').forEach(el => {
        el.addEventListener('change', calculateTotal);
        el.addEventListener('input', calculateTotal);
    });
    
    calculateTotal();
</script>
@endsection