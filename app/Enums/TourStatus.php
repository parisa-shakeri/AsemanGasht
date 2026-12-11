<?php

namespace App\Enums;

enum TourStatus: int
{
    case DRAFT = 0;
    case ACTIVE = 1;
    case FULL = 2;
    case COMPLETED = 3;
    case CANCELLED = 4;

    public function title(): string
    {
        return match ($this) {
            self::DRAFT => 'پیش‌نویس',
            self::ACTIVE => 'فعال',
            self::FULL => 'ظرفیت تکمیل شده',
            self::COMPLETED => 'برگزار شده',
            self::CANCELLED => 'لغو شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::DRAFT => 'secondary',
            self::ACTIVE => 'success',
            self::FULL => 'warning',
            self::COMPLETED => 'primary',
            self::CANCELLED => 'danger',
        };
    }
}
