<?php

namespace App\Enums;

enum LoanInstallmentStatusEnum: string
{

    case PENDING = 'pending';
    case PARTIAL = 'partial';
    case PAID = 'paid';
    case LATE = 'late';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'pendiente',
            self::PARTIAL => 'partial',
            self::PAID => 'paid',
            self::LATE => 'late',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
