<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Pcc01Form extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pcc01_forms';

    protected $fillable = [
        'cash_register_id',
        'submitted_by',
        'full_name',
        'identity_card',
        'civil_status',
        'address',
        'landline',
        'mobile',
        'email',
        'income_type',
        'workplace',
        'workplace_address',
        'monthly_income',
        'funds_origin',
        'funds_destination',
    ];

    public function cashRegister()
    {
        return $this->belongsTo(CashRegister::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}
