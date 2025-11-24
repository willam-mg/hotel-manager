<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MoneyTransfer extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'cash_register_id',
        'type',
        'sender_name',
        'sender_document',
        'receiver_name',
        'amount',
        'reference_code',
        'status',
        'receiver_document',
        'pickup_city',
        'pickup_province',
        'currency',
        'comision'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'comision' => 'decimal:2',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    public function cashRegister() {
        return $this->belongsTo(CashRegister::class);
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
