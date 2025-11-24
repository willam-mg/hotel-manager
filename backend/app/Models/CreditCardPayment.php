<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditCardPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'cash_register_id',
        'credit_card_id',
        'account_id',
        'payment_type',
        'amount',
        'amount_other',
        'currency',
        'payment_date', 
        'status',
        'payer_name',
        'payer_type_document',
        'payer_document',
        'payer_phone',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    public function creditCard()
    {
        return $this->belongsTo(CreditCard::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
