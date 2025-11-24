<?php

namespace App\Enums;

enum GuestDocumentTypeEnum: string
{
    case DOCUMENT_TYPE_CI = 'ci';
    case DOCUMENT_TYPE_PASSPORT = 'passport';
    case DOCUMENT_TYPE_OTHER = 'other';

    public function label(): string
    {
        return match ($this) {
            self::DOCUMENT_TYPE_CI => 'Cedula de identidad',
            self::DOCUMENT_TYPE_PASSPORT => 'Pasaporte',
            self::DOCUMENT_TYPE_OTHER => 'Otro',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
