<?php
namespace App\Models;

use App\Enums\Currency;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CashCount extends Model {
    use SoftDeletes;
    
    protected $fillable = [
        'cash_register_id',
        'currency',
        'denomination',
        'quantity',
        'total',
    ];

    protected $appends = [
        'currency_name',
        'currency_symbol',
    ];

    public function register() {
        return $this->belongsTo(CashRegister::class);
    }

    public function getCurrencyNameAttribute() {
        return Currency::NAMES[$this->currency];
    }
    public function getCurrencySymbolAttribute() {
        return Currency::SYMBOLS[$this->currency];
    }
}
