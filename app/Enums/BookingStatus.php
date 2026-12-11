<?php

namespace App\Enums;

enum BookingStatus: int
{
    case PENDING = 0;
    case CONFIRMED = 1;
    case PAID = 2;
    case CANCELLED = 3;
    case COMPLETED = 4;

    public function title(): string
    {
        return match ($this) {
            self::PENDING => 'در انتظار پرداخت',
            self::CONFIRMED => 'تأیید شده',
            self::PAID => 'پرداخت شده',
            self::CANCELLED => 'لغو شده',
            self::COMPLETED => 'تکمیل شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::CONFIRMED => 'info',
            self::PAID => 'success',
            self::CANCELLED => 'danger',
            self::COMPLETED => 'primary',
        };
    }
}
