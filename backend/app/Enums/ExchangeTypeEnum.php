<?php

namespace App\Enums;

enum ExchangeTypeEnum: string
{
    case PURCHASE = 'compra';
    case SELL = 'venta';

    public function label(): string
    {
        return match($this){
            self::PURCHASE => 'compra',
            self::SELL => 'venta',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
