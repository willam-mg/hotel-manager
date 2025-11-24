<?php

namespace App\Enums;

enum LoanInstallmentTypePaymentEnum: string
{
    case CUOTA = 'total';
    case TOTAL = 'cuota';

    public function label(): string
    {
        return match($this){
            self::CUOTA => 'Cuota',
            self::TOTAL => 'Total',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
