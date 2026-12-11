<?php

namespace App\Enums;

enum TourBookingStatus: int
{
    case PENDING = 0;
    case CONFIRMED = 1;
    case CANCELLED = 2;
    case COMPLETED = 3;
    case REFUNDED = 4;

    public function title(): string
    {
        return match ($this) {
            self::PENDING => 'در انتظار تأیید',
            self::CONFIRMED => 'تأیید شده',
            self::CANCELLED => 'لغو شده',
            self::COMPLETED => 'تکمیل شده',
            self::REFUNDED => 'بازپرداخت شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::CONFIRMED => 'success',
            self::CANCELLED => 'danger',
            self::COMPLETED => 'primary',
            self::REFUNDED => 'info',
        };
    }
}
