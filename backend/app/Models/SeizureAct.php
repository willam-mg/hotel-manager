<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeizureAct extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'financial_entity',
        'agency',
        'date',
        'city',
        'department',
        'first_name',
        'last_name',
        'document_number',
        'phone',
    ];

    public function items()
    {
        return $this->hasMany(SeizedItem::class);
    }
}
