<?php

namespace App\Models;

use App\Enums\Currency;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transfer extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'transaction_origin_id',
        'transaction_destination_id',
        'currency',
        'amount',
        'date_transfer',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    public function transactionOrigin() {
        return $this->belongsTo(Transaction::class, 'transaction_origin_id');
    }

    public function transactionDestination() {
        return $this->belongsTo(Transaction::class, 'transaction_destination_id');
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
