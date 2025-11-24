<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ForeignExchangeOperation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'cash_register_id',
        'type',
        'amount_bob',
        'amount_usd',
        'exchange_rate',
        'client_name',
    ];

    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }
}
