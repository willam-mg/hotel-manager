<?php

namespace App\Enums;

enum AccountPlazoFijoTypeEnum: string
{
    case TOTAL = 'total';
    case TOTAL_INTERES = 'total_interes';

    public function label(): string
    {
        return match($this){
            self::TOTAL => 'total',
            self::TOTAL_INTERES => 'total_interes',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
