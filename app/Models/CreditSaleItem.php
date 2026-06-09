<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditSaleItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_sale_id',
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

    public function creditSale()
    {
        return $this->belongsTo(CreditSale::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}