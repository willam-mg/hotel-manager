<?php

namespace App\Enums;

enum MoneyTransferTypeEnum: string
{
    case SENDING = 'envio';
    case PAYMENT = 'pago';

    public function label(): string
    {
        return match($this){
            self::SENDING => 'envio',
            self::PAYMENT => 'pago',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
