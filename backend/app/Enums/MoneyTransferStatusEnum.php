<?php

namespace App\Enums;

enum MoneyTransferStatusEnum: string
{
    case PENDING = 'pendiente';
    case PAID    = 'pagado';

    public function label(): string
    {
        return match($this){
            self::PENDING => 'pendiente',
            self::PAID => 'pagado',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
