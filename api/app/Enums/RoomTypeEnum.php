<?php

namespace App\Enums;

enum RoomTypeEnum: string
{
    case TYPE_SINGLE = 'simple';
    case TYPE_DOBLE = 'doble';
    case TYPE_SUIT = 'suite';

    public function label(): string
    {
        return match ($this) {
            self::TYPE_SINGLE => 'Simple',
            self::TYPE_DOBLE => 'Doble',
            self::TYPE_SUIT => 'Suit',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
