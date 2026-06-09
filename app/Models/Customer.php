<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'contact_number',
        'email',
        'credit_limit',
        'payday_schedule',
        'custom_payday',
        'address',
        'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function creditSales()
    {
        return $this->hasMany(CreditSale::class);
    }

    public function getOutstandingBalanceAttribute()
    {
        return $this->creditSales()
            ->whereIn('status', ['unpaid', 'partially_paid'])
            ->sum(\DB::raw('total_amount - paid_amount'));
    }

    public function getRemainingCreditLimitAttribute()
    {
        if ($this->credit_limit <= 0) {
            return 999999999;
        }
        $remaining = $this->credit_limit - $this->outstanding_balance;
        return $remaining < 0 ? 0 : $remaining;
    }
    
    public function hasCreditLimit()
    {
        return $this->credit_limit > 0;
    }

    public function calculateDueDate()
    {
        $today = Carbon::now();
        $saleDate = Carbon::now();
        
        switch ($this->payday_schedule) {
            case 'twice_monthly':
                // 15th or 30th/31st
                if ($saleDate->day <= 15) {
                    return Carbon::create($saleDate->year, $saleDate->month, 15);
                } else {
                    return $saleDate->copy()->endOfMonth();
                }
                
            case 'weekly':
                // Next Friday
                $friday = $saleDate->copy()->next(Carbon::FRIDAY);
                return $friday;
                
            case 'custom':
                // Next month on custom day
                $customDay = (int)$this->custom_payday;
                $dueDate = $saleDate->copy()->addMonth()->setDay($customDay);
                return $dueDate;
                
            default:
                return $saleDate->copy()->addDays(7);
        }
    }
}