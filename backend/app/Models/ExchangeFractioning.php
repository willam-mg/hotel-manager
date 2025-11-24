<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExchangeFractioning extends Model
{
    use HasFactory;

    protected $table = 'exchange_fractioning';

    protected $fillable = [
        'cash_register_id',
        'currency',
        'amount',
        'pieces_number',
        'amount_to_deliver',
        'pieces_to_deliver',
        'applicant_name',
        'identity_card',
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
