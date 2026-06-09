<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'category',
        'selling_price',
        'investment_cost',
        'description',
        'is_active',
    ];

    protected $casts = [
        'selling_price' => 'decimal:2',
        'investment_cost' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function getProfitAttribute()
    {
        return $this->selling_price - $this->investment_cost;
    }

    public function cashSaleItems()
    {
        return $this->hasMany(CashSaleItem::class);
    }

    public function creditSaleItems()
    {
        return $this->hasMany(CreditSaleItem::class);
    }
}