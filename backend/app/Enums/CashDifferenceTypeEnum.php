<?php

namespace App\Enums;

enum CashDifferenceTypeEnum: string
{
    case CASH_OVERAGE = 'sobrante';
    case CASH_SHORTAGE = 'faltante';

    public function label(): string
    {
        return match($this){
            self::CASH_OVERAGE => 'Sobrante',
            self::CASH_SHORTAGE => 'Faltante',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
