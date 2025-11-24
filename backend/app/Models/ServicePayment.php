<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicePayment extends Model
{
    use SoftDeletes;

    protected $table = 'services_payments';

    protected $fillable = [
        'cash_register_id',
        'service_name',
        'reference_number',
        'amount',
        'client_name',
        'currency',
        'payer_name',
        'payer_document',
    ];

    protected $casts = [
        'amount' => 'decimal:2'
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
