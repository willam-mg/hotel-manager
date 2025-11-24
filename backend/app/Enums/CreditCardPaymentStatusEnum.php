<?php

namespace App\Enums;

enum CreditCardPaymentStatusEnum: string
{

    case PENDING = 'pendiente';
    case PROCESSED = 'procesado';
    case FAILED = 'fallido';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'pendiente',
            self::PROCESSED => 'procesado',
            self::FAILED => 'fallido',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
