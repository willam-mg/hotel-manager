<?php
namespace App\Enums;

class WithdrawalStatusEnum {
    const PENDING = 'pendiente';
    const APPROVED = 'aprobado';
    const REJECTED = 'rechazado';

    public static function values(): array {
        return [
            self::PENDING,
            self::APPROVED,
            self::REJECTED,
        ];
    }
}