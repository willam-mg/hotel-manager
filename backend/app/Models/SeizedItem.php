<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SeizedItem extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'seizure_act_id',
        'currency',
        'denomination',
        'number',
        'series',
        'seizure_reason',
        'falsification_type',
        'quantity',
    ];

    public function act()
    {
        return $this->belongsTo(SeizureAct::class, 'seizure_act_id');
    }
}
