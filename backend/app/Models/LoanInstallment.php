<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LoanInstallment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'loan_id',
        'installment_number',
        'amount_due',
        'amount_paid',
        'capital',
        'interest',
        'insurance',
        'due_date',
        'payment_date',
        'status',
        'operation_credit',
        'balance',
        'monthly_term',
        'annual_rate',
        'fixed_installment',
        'capital_amortization',
        'total_installment',
        'remaining_balance',
        'type_payment',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }
}
