<?php

namespace App\Http\Controllers;

use App\Models\CashSale;
use App\Models\CashSaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CashSaleController extends Controller
{
    public function index(Request $request)
    {
        $query = CashSale::with('user');
        
        if ($request->filled('start_date')) {
            $query->whereDate('sale_date', '>=', $request->start_date);
        }
        
        if ($request->filled('end_date')) {
            $query->whereDate('sale_date', '<=', $request->end_date);
        }
        
        $cashSales = $query->orderBy('sale_date', 'desc')->paginate(15);
        
        return view('cash-sales.index', compact('cashSales'));
    }
    
    public function create()
    {
        $products = Product::where('is_active', true)->orderBy('name')->get();
        return view('cash-sales.create', compact('products'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);
        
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
            
            $cashSale = CashSale::create([
                'user_id' => auth()->id(),
                'sale_date' => now(),
                'total_amount' => $totalAmount,
                'notes' => $request->notes,
            ]);
            
            foreach ($saleItems as $item) {
                $item['cash_sale_id'] = $cashSale->id;
                CashSaleItem::create($item);
            }
            
            DB::commit();
            
            return redirect()->route('cash-sales.index')
                ->with('success', 'Cash sale recorded successfully. Total: ₱' . number_format($totalAmount, 2));
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to record cash sale: ' . $e->getMessage());
        }
    }
    
    public function show(CashSale $cashSale)
    {
        $cashSale->load('items.product', 'user');
        return view('cash-sales.show', compact('cashSale'));
    }
    
    public function destroy(CashSale $cashSale)
    {
        $cashSale->delete();
        
        return redirect()->route('cash-sales.index')
            ->with('success', 'Cash sale deleted successfully.');
    }
}