<?php

namespace App\Enums;

enum CashMovementFlowEnum: string
{
    case IN = 'in';
    case OUT = 'out';

    public function label(): string
    {
        return match ($this) {
            self::IN => 'Ingreso',
            self::OUT => 'Egreso',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
