<?php

namespace App\Enums;

enum PaymentTypeEnum: string
{
    case QR_TYPE = 'qr';
    case TARGET_TYPE = 'tarjeta';
    case REMESA_TYPE = 'remesa';
    case CASH_TYPE = 'efectivo';
    case TRANSACTION_TYPE = 'transferencia';

    public function label(): string
    {
        return match ($this) {
            self::QR_TYPE => 'QR',
            self::TARGET_TYPE => 'Tarjeta',
            self::REMESA_TYPE => 'Remesa',
            self::CASH_TYPE => 'Efectivo',
            self::TRANSACTION_TYPE => 'Transferencia',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
