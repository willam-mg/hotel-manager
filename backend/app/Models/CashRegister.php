<?php

namespace App\Models;

use App\Enums\CashMovementFlowEnum;
use App\Enums\CashMovementTypeEnum;
use App\Enums\CashRegisterStatusEnum;
use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashRegister extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'user_id',
        'opening_amount',
        'closing_amount',
        'status',
        'opened_at',
        'closed_at',
        'observations',
        'currency',
        'declared',
    ];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'opening_amount' => 'decimal:2',
        'closing_amount' => 'decimal:2',
        'status' => CashRegisterStatusEnum::class,
        'declared' => 'boolean',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    public function cashMovements()
    {
        return $this->hasMany(CashMovement::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function cashCounts()
    {
        return $this->hasMany(CashCount::class);
    }

    public function balance(): float
    {
        // $openingAmount = (float) $this->opening_amount;
        $openingAmount = 0;
    
        $totalIn = $this->cashMovements()->where('flow', CashMovementFlowEnum::IN)->sum('amount');
        $totalOut = $this->cashMovements()->where('flow', CashMovementFlowEnum::OUT)->sum('amount');
        $movementsTotal = $totalIn - $totalOut;
        return round($openingAmount + $movementsTotal, 2);
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
