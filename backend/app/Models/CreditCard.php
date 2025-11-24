<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'number',
        'account_id',
        'holder_name',
        'credit_limit',
        'balance',
        'interest_rate',
        'status',
        'minimum_amount',
        'total_amount',
        // new attr
        'credit_card_amount',
        'capital_amortization',
        'monthly_interest',
        'insurance_fee',
        'maintenance_fee',
        'min_payment_with_capital',
        'total_min_payment',
        'full_payment_with_capital',
        'total_full_payment',
    ];

    public function payments()
    {
        return $this->hasMany(CreditCardPayment::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
