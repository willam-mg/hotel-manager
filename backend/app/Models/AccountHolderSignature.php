<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AccountHolderSignature extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'signature_src',
    ];

    protected $appends = [
        'signature'
    ];

    public function accountHolder() {
        return $this->belongsTo(AccountHolder::class);
    }

    public function getSignatureAttribute() {
        // return $this->signature_src != "" ? asset('storage/' . $this->signature_src): null;
        return $this->signature_src ? url('/') . '/storage/uploads/' . $this->signature_src : null;
    }
}
