<?php
namespace App\Enums;

enum LoanStatusEnum: string
{

    case ACTIVE = 'active';
    case CLOSED = 'closed';
    case DEFAULTED = 'defaulted';
    case CANCELED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'active',
            self::CLOSED => 'closed',
            self::DEFAULTED => 'defaulted',
            self::CANCELED => 'cancelled',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
