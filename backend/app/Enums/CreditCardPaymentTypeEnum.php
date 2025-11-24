<?php

namespace App\Enums;

enum CreditCardPaymentTypeEnum: string
{

    case MINIMUM = 'minimo';
    case TOTAL = 'total';
    case OTHER = 'otro';

    public function label(): string
    {
        return match ($this) {
            self::MINIMUM => 'minimo',
            self::TOTAL => 'total',
            self::OTHER => 'otro',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
