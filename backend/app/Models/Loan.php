<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Loan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'account_id',
        'loan_number',
        'amount',
        'interest_rate',
        'term_months',
        'monthly_payment',
        'start_date',
        'end_date',
        'currency',
        'status',
    ];

    public function account()
    {
        return $this->belongsTo(Account::class);
    }

    public function installments()
    {
        return $this->hasMany(LoanInstallment::class);
    }

    public function holders()
    {
        return $this->belongsToMany(AccountHolder::class, 'loan_account_holder');
    }
}
