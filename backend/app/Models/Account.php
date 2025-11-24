<?php

namespace App\Models;

use App\Enums\AccountManagementEnum;
use App\Enums\AccountTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Account extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'management',
        'account_number',
        'client_name',
        'type',
        'balance',
        'currency',
        // attr plazo fijo
        'type_payment_plazo_fijo',
        'interest_rate',
        'term_months',
        'total_interest',
        'monthly_interest',
        'final_amount',
        'final_amount_with_monthly_interest',
    ];

    protected $casts = [
        'management' => AccountManagementEnum::class,
        'type' => AccountTypeEnum::class,
        'balance' => 'decimal:2',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function accountHolders()
    {
        return $this->hasMany(AccountHolder::class);
    }
}
