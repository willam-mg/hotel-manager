<?php

namespace App\Enums;

enum RoomStatusEnum: string
{
    case STATUS_AVAILABLE = 'available';
    case STATUS_OCUPIED = 'ocupied';
    case STATUS_MAINTENANCE = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::STATUS_AVAILABLE => 'Disponible',
            self::STATUS_OCUPIED => 'Ocupado',
            self::STATUS_MAINTENANCE => 'Mantenimiento',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
