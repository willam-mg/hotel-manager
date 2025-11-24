<?php

namespace App\Enums;

enum TransactionTypeEnum: string
{
    case DEPOSIT = 'depósito';
    case WITHDRAWAL = 'retirada';
    case TRANSFER = 'transferencia';
    case PAYMENT = 'pago'; //pago plazo fijo
    case PAYMENT_LOAN = 'pago_credito'; //pago credito
    case REFUND = 'reembolso'; // cancelacion pago plazo fijo
    case FEE = 'tasa';
    case ADJUSTMENT = 'ajuste';

    public function label(): string
    {
        return match ($this) {
            self::DEPOSIT => 'depósito',
            self::WITHDRAWAL => 'retirada',
            self::TRANSFER => 'transferencia',
            self::PAYMENT => 'pago',
            self::PAYMENT_LOAN => 'pago_credito',
            self::REFUND => 'reembolso',
            self::FEE => 'tasa',
            self::ADJUSTMENT => 'ajuste',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
