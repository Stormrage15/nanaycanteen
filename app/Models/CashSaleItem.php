<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashSaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_sale_id',
        'product_id',
        'quantity',
        'price',
        'total',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'price' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    public function cashSale()
    {
        return $this->belongsTo(CashSale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}