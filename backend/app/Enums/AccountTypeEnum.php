<?php

namespace App\Enums;

enum AccountTypeEnum: string
{
    case SAVINGS = 'ahorros';
    case CURRENCY = 'corriente';
    case PLAZO_FIJO = 'plazo_fijo';
    case CREDIT_CARD = 'tarjeta_credito';
    case CREDIT = 'credito';

    public function label(): string
    {
        return match($this){
            self::SAVINGS => 'ahorros',
            self::CURRENCY => 'corriente',
            self::PLAZO_FIJO => 'plazo_fijo',
            self::CREDIT_CARD => 'tarjeta_credito',
            self::CREDIT => 'credito',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
