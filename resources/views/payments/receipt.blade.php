<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Payment Receipt - {{ $receiptNo }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Courier New', monospace;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            background: #f0f0f0;
        }
        .receipt {
            width: 350px;
            margin: 0 auto;
            background: white;
            border: 1px solid #ccc;
            padding: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 1px dashed #000;
            padding-bottom: 10px;
            margin-bottom: 10px;
        }
        .header h1 {
            font-size: 18px;
            margin: 0 0 5px 0;
        }
        .header p {
            margin: 3px 0;
            font-size: 10px;
        }
        .details {
            margin-bottom: 15px;
        }
        .details table {
            width: 100%;
        }
        .details td {
            padding: 4px 0;
        }
        .amount {
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 15px 0;
            padding: 10px;
            background: #f0f0f0;
            border: 1px solid #ddd;
        }
        .footer {
            text-align: center;
            border-top: 1px dashed #000;
            padding-top: 10px;
            margin-top: 10px;
            font-size: 10px;
        }
        .buttons {
            text-align: center;
            margin-top: 20px;
        }
        button {
            padding: 10px 20px;
            font-size: 14px;
            cursor: pointer;
            margin: 0 5px;
            border: none;
            border-radius: 5px;
        }
        .btn-print {
            background-color: #4CAF50;
            color: white;
        }
        .btn-close {
            background-color: #f44336;
            color: white;
        }
        @media print {
            .buttons {
                display: none;
            }
            body {
                background: white;
                padding: 0;
            }
            .receipt {
                box-shadow: none;
                border: none;
                width: 100%;
                margin: 0;
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="header">
            <h1>NANAY CANTEEN</h1>
            <p>Camp Efigenio C. Navarro, Brgy. Suqui, Calapan City</p>
            <p>Tel: 0956-683-1694</p>
            <p>VAT REG TIN: 185-205-346-000</p>
        </div>
        
        <div class="details">
            <table>
                <tr><td width="45%">Receipt No:</td><td><strong>{{ $receiptNo }}</strong></td></tr>
                <tr><td>Date:</td><td>{{ $payment->payment_date->format('F d, Y') }}</td></tr>
                <tr><td>Time:</td><td>{{ $payment->created_at->format('h:i A') }}</td></tr>
                <tr><td>Cashier:</td><td>{{ $payment->user->name }}</td></tr>
                <tr><td colspan="2"><hr style="margin: 5px 0"></td></tr>
                <tr><td>Customer:</td><td><strong>{{ $payment->creditSale->customer->name }}</strong></td></tr>
                <tr><td>Credit Sale #:</td><td>CS-{{ str_pad($payment->credit_sale_id, 6, '0', STR_PAD_LEFT) }}</td></tr>
                <tr><td>Reference:</td><td>{{ $payment->reference_number ?? 'N/A' }}</td></tr>
            </table>
        </div>
        
        <div class="amount">
            AMOUNT PAID: ₱{{ number_format($payment->amount, 2) }}
        </div>
        
        <div class="details">
            <table>
                <tr><td>Previous Balance:</td><td align="right">₱{{ number_format($payment->creditSale->total_amount, 2) }}</td></tr>
                <tr><td>Previous Payments:</td><td align="right">(₱{{ number_format($payment->creditSale->paid_amount - $payment->amount, 2) }})</td></tr>
                <tr><td><strong>Current Payment:</strong></td><td align="right"><strong>(₱{{ number_format($payment->amount, 2) }})</strong></td></tr>
                <tr><td colspan="2"><hr></td></tr>
                <tr><td><strong>Remaining Balance:</strong></td><td align="right"><strong>₱{{ number_format($remainingBalance, 2) }}</strong></td></tr>
            </table>
        </div>
        
        <div class="footer">
            <p>Thank you for your payment!</p>
            @if($remainingBalance > 0)
                <p style="color: #ff6600;">Remaining balance: ₱{{ number_format($remainingBalance, 2) }}</p>
            @else
                <p style="color: green;">FULLY PAID! Thank you!</p>
            @endif
            <p>*** This is a system-generated receipt ***</p>
        </div>
    </div>
    
    <div class="buttons">
        <button class="btn-print" onclick="window.print()">🖨️ Print Receipt</button>
        <button class="btn-close" onclick="window.location.href='{{ route('payments.index') }}'">← Back to Payments</button>
    </div>
</body>
</html>