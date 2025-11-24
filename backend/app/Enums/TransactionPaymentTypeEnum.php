<?php

namespace App\Enums;

enum TransactionPaymentTypeEnum: string
{
    case TOTAL = 'total';
    case INTERES = 'interes';

    public function label(): string
    {
        return match ($this) {
            self::TOTAL => 'Total',
            self::INTERES => 'Interes',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
