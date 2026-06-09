<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'credit_sale_id',
        'user_id',
        'payment_date',
        'amount',
        'reference_number',
        'notes',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function creditSale()
    {
        return $this->belongsTo(CreditSale::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}