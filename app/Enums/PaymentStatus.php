<?php

namespace App\Enums;

enum PaymentStatus: int
{
    case PENDING = 0;
    case SUCCESSFUL = 1;
    case FAILED = 2;
    case REFUNDED = 3;
    case CANCELLED = 4;

    public function title(): string
    {
        return match ($this) {
            self::PENDING => 'در انتظار پرداخت',
            self::SUCCESSFUL => 'پرداخت موفق',
            self::FAILED => 'پرداخت ناموفق',
            self::REFUNDED => 'بازپرداخت شده',
            self::CANCELLED => 'لغو شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::SUCCESSFUL => 'success',
            self::FAILED => 'danger',
            self::REFUNDED => 'info',
            self::CANCELLED => 'secondary',
        };
    }
}
