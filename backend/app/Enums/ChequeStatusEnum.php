<?php

namespace App\Enums;

enum ChequeStatusEnum: string
{
    case EMITED = 'emitido';
    case CASHED = 'cobrado';
    case CERTIFICATED = 'certificado';
    case REJECTED = 'rechazado';

    public function label(): string
    {
        return match($this){
            self::EMITED => 'emitido',
            self::CASHED => 'cobrado',
            self::CERTIFICATED => 'certificado',
            self::REJECTED => 'rechazado',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
