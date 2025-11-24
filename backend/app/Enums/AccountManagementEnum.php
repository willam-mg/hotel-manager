<?php

namespace App\Enums;

enum AccountManagementEnum: string
{
    case INDIVIDUAL = 'individual';
    case JOINT = 'conjunta';
    case INDiSTINT = 'indistinta';

    public function label(): string
    {
        return match($this){
            self::INDIVIDUAL => 'Individual',
            self::JOINT => 'Conjunta',
            self::INDiSTINT => 'Indistinta',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
