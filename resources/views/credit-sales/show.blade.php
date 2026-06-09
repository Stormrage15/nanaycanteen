@extends('layouts.app')

@section('title', 'Credit Sale Details')

@section('content')
<div class="py-12">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-bold">Credit Sale Details</h2>
                    <div>
                        <a href="{{ route('credit-sales.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                            ← Back to List
                        </a>
                        @if($creditSale->status != 'paid')
                            <a href="{{ route('payments.create', ['credit_sale_id' => $creditSale->id]) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded ml-2">
                                Record Payment
                            </a>
                        @endif
                        <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded ml-2">
                            🖨️ Print
                        </button>
                    </div>
                </div>
                
                <!-- Status Banner -->
                <div class="mb-6 p-4 rounded-lg 
                    @if($creditSale->status == 'paid') bg-green-100 border border-green-400
                    @elseif($creditSale->status == 'partially_paid') bg-yellow-100 border border-yellow-400
                    @else bg-red-100 border border-red-400 @endif">
                    <div class="flex justify-between items-center">
                        <div>
                            <p class="text-sm font-bold">STATUS</p>
                            <p class="text-xl font-bold uppercase">{{ $creditSale->status }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm">Remaining Balance</p>
                            <p class="text-2xl font-bold text-red-600">₱{{ number_format($remainingBalance, 2) }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Sale Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div class="border rounded-lg p-4">
                        <h3 class="font-bold text-lg mb-3 border-b pb-2">Sale Information</h3>
                        <table class="w-full">
                            <tr>
                                <td class="py-1 text-gray-600">Transaction #:</td>
                                <td class="py-1 font-bold">CS-{{ str_pad($creditSale->id, 6, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Sale Date:</td>
                                <td class="py-1">{{ $creditSale->sale_date->format('F d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Due Date:</td>
                                <td class="py-1 font-bold {{ $creditSale->isOverdue() ? 'text-red-600' : '' }}">
                                    {{ $creditSale->due_date->format('F d, Y') }}
                                    @if($creditSale->isOverdue()) (OVERDUE) @endif
                                </td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Cashier:</td>
                                <td class="py-1">{{ $creditSale->user->name }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Notes:</td>
                                <td class="py-1">{{ $creditSale->notes ?? 'No notes' }}</td>
                            </tr>
                        </table>
                    </div>
                    
                    <div class="border rounded-lg p-4">
                        <h3 class="font-bold text-lg mb-3 border-b pb-2">Customer Information</h3>
                        <table class="w-full">
                            <tr>
                                <td class="py-1 text-gray-600">Customer Name:</td>
                                <td class="py-1 font-bold">{{ $creditSale->customer->name }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Customer Type:</td>
                                <td class="py-1 capitalize">{{ $creditSale->customer->type }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Contact:</td>
                                <td class="py-1">{{ $creditSale->customer->contact_number ?? 'N/A' }}</td>
                            </tr>
                            <tr>
                                <td class="py-1 text-gray-600">Credit Limit:</td>
                                <td class="py-1">
                                    @if($creditSale->customer->credit_limit > 0)
                                        ₱{{ number_format($creditSale->customer->credit_limit, 2) }}
                                    @else
                                        No Limit
                                    @endif
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <!-- Products Purchased -->
                <div class="border rounded-lg p-4 mb-6">
                    <h3 class="font-bold text-lg mb-3 border-b pb-2">Products Purchased</h3>
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="px-4 py-2 text-left">Product</th>
                                <th class="px-4 py-2 text-right">Quantity</th>
                                <th class="px-4 py-2 text-right">Price</th>
                                <th class="px-4 py-2 text-right">Total</th>
                             </tr>
                        </thead>
                        <tbody>
                            @foreach($creditSale->items as $item)
                            <tr class="border-b">
                                <td class="px-4 py-2">{{ $item->product->name }}</td>
                                <td class="px-4 py-2 text-right">{{ $item->quantity }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($item->price, 2) }}</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($item->total, 2) }}</td>
                             </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="bg-gray-50 font-bold">
                                <td colspan="3" class="px-4 py-2 text-right">TOTAL AMOUNT:</td>
                                <td class="px-4 py-2 text-right">₱{{ number_format($creditSale->total_amount, 2) }}</td>
                             </tr>
                        </tfoot>
                    </table>
                </div>
                
                <!-- Payment History -->
                <div class="border rounded-lg p-4">
                    <h3 class="font-bold text-lg mb-3 border-b pb-2">Payment History</h3>
                    @if($creditSale->payments->count() > 0)
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-gray-100">
                                    <th class="px-4 py-2 text-left">Date</th>
                                    <th class="px-4 py-2 text-left">Receipt #</th>
                                    <th class="px-4 py-2 text-right">Amount</th>
                                    <th class="px-4 py-2 text-left">Reference</th>
                                    <th class="px-4 py-2 text-left">Cashier</th>
                                    <th class="px-4 py-2 text-center">Receipt</th>
                                 </tr>
                            </thead>
                            <tbody>
                                @foreach($creditSale->payments as $payment)
                                <tr class="border-b">
                                    <td class="px-4 py-2">{{ $payment->payment_date->format('M d, Y') }}</td>
                                    <td class="px-4 py-2">PAY-{{ str_pad($payment->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    <td class="px-4 py-2 text-right text-green-600 font-bold">+₱{{ number_format($payment->amount, 2) }}</td>
                                    <td class="px-4 py-2">{{ $payment->reference_number ?? 'N/A' }}</td>
                                    <td class="px-4 py-2">{{ $payment->user->name }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="text-blue-600 hover:text-blue-800">View</a>
                                     </td>
                                 </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-gray-50 font-bold">
                                    <td colspan="2" class="px-4 py-2 text-right">TOTAL PAID:</td>
                                    <td class="px-4 py-2 text-right text-green-600">₱{{ number_format($creditSale->paid_amount, 2) }}</td>
                                    <td colspan="3"></td>
                                 </tr>
                                <tr class="bg-red-50 font-bold">
                                    <td colspan="2" class="px-4 py-2 text-right">REMAINING BALANCE:</td>
                                    <td class="px-4 py-2 text-right text-red-600">₱{{ number_format($remainingBalance, 2) }}</td>
                                    <td colspan="3"></td>
                                 </tr>
                            </tfoot>
                        </table>
                    @else
                        <p class="text-gray-500 text-center py-4">No payments recorded yet.</p>
                        @if($creditSale->status != 'paid')
                            <div class="text-center mt-2">
                                <a href="{{ route('payments.create', ['credit_sale_id' => $creditSale->id]) }}" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                                    Record First Payment
                                </a>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @media print {
        .bg-gray-500, .bg-green-600, .bg-blue-600, .bg-gray-100, .bg-gray-50, .bg-red-50 {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
        .py-12 {
            padding: 0;
        }
        button, .ml-2, .bg-gray-500, .bg-green-600, .bg-blue-600 {
            display: none !important;
        }
    }
</style>
@endsection