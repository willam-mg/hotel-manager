<?php

namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cheque extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'account_id',
        'account_destination_id',
        'cheque_number',
        'amount',
        'status',
        'certified_at',
        'cashed_at',
        'confirmed',
        'payer_name',
        'payer_type_document',
        'payer_document',
        'currency',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'confirmed' => 'boolean',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function accountDestination()
    {
        return $this->belongsTo(Account::class, 'account_destination_id');
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
