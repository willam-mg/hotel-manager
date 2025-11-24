<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class CreditCardWithdrawal extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'credit_card_withdrawals';

    protected $fillable = [
        'cash_register_id',
        'credit_card_id',
        'account_id',
        'account_holder_id',
        'amount',
        'currency',
        'withdrawal_date',
        'status',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    // Relaciones
    public function creditCard()
    {
        return $this->belongsTo(CreditCard::class);
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
    
    public function accountHolder()
    {
        return $this->belongsTo(AccountHolder::class);
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
