<?php

namespace App\Enums;

enum CreditCardStatusEnum: string
{

    case ACTIVE = 'active';
    case BLOCKED = 'blocked';
    case CLOSED = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::ACTIVE => 'active',
            self::BLOCKED => 'blocked',
            self::CLOSED => 'closed',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
