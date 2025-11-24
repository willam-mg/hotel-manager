<?php

namespace App\Models;

use App\Enums\Currency;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transaction extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'cash_register_id',
        'account_id',
        'account_holder_id',
        'type',
        'payment_type',
        'amount',
        'currency',
        'reference_number',
        'exchange_rate',
        'description',
        'secuencial',
        'payer_name',
        'payer_type_document',
        'payer_document',
        'payer_phone',
        'payer_signature_src',
        'date_transaction',
        'flow',
        'confirmed',
        'loan_installment_id',
        // attr plazo fijo
        'type_payment_plazo_fijo',
        'interest_rate',
        'term_months',
        'total_interest',
        'monthly_interest',
        'final_amount',
        'final_amount_with_monthly_interest',
        'canceled',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'exchange_rate' => 'decimal:2',
        'confirmed' => 'boolean',
        'canceled' => 'boolean',
    ];

    protected $appends = [
        'payer_signature',
        'date_transaction_date',
        'date_transaction_time',
        'currency_name',
        'currency_symbol',
    ];

    public function cashRegister() {
        return $this->belongsTo(CashRegister::class);
    }

    public function account() {
        return $this->belongsTo(Account::class);
    }
    
    public function accountHolder() {
        return $this->belongsTo(AccountHolder::class);
    }

    public function getPayerSignatureAttribute() {
        // return $this->payer_signature_src ? asset($this->payer_signature_src) : null;
        return $this->src_foto ? url('/') . '/storage/uploads/' . $this->src_foto : null;
    }

    public function getDateTransactionDateAttribute() {
        return $this->date_transaction ? Carbon::parse($this->date_transaction)->format('Y-m-d') : null;
    }

    public function getDateTransactionTimeAttribute() {
        return $this->date_transaction ? Carbon::parse($this->date_transaction)->format('H:i') : null;
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }

    public function loanInstallment() {
        return $this->belongsTo(LoanInstallment::class);
    }
}
