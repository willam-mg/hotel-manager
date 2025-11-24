<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashDifference extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'cash_register_id',
        'expected_amount',
        'real_amount',
        'difference',
        'type',
        'reason',
    ];

    protected $casts = [
        'expected_amount' => 'decimal:2',
        'real_amount' => 'decimal:2',
        'difference' => 'decimal:2',
    ];

    public function cash_register()
    {
        return $this->belongsTo(CashRegister::class);
    }
}
