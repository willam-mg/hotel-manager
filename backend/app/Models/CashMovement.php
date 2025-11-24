<?php

namespace App\Models;

use App\Enums\CashMovementFlowEnum;
use App\Enums\CashMovementTypeEnum;
use App\Enums\Currency;
use App\Traits\HasCancel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashMovement extends Model
{
    use SoftDeletes, HasCancel;

    const CURRENCY = 'BOB';
    
    protected $fillable = [
        'cash_register_id',
        'type',
        'amount',
        'description',
        'performed_by',
        'related_account_id',
        'currency',
        'flow',
        'related_transaction_id',
        'related_cheque_id',
        'related_transfer_id',
        'related_service_payment_id',
        'related_cash_credit_payment_id',
        'related_cash_credit_withdrawal_id',
        'related_loan_installemnt_id',
        'canceled',
        'canceled_at',
        'datetime_created',
        'secuencial_number',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'type' => CashMovementTypeEnum::class,
        'canceled' => 'boolean'
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
        'flow_name',
    ];

    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function performedBy()
    {
        return $this->belongsTo(User::class, 'performed_by');
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }

    public static function generarSecuencial()
    {
        $ultimo = self::orderBy('secuencial_number', 'desc')->first();

        return $ultimo ? intval($ultimo->secuencial_number) + 1 : 1;
    }

    public function cancel() 
    {
        $this->canceled = true;
        $this->canceled_at = now();
        $this->save();
    }

    public function getFlowNameAttribute(): string
    {
        return CashMovementFlowEnum::from($this->flow)->label();
    }
}
