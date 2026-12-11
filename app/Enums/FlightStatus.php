<?php

namespace App\Enums;

enum FlightStatus: int
{
    case SCHEDULED = 0;
    case BOARDING = 1;
    case DEPARTED = 2;
    case ARRIVED = 3;
    case DELAYED = 4;
    case CANCELLED = 5;

    public function title(): string
    {
        return match ($this) {
            self::SCHEDULED => 'برنامه‌ریزی شده',
            self::BOARDING => 'در حال سوار شدن',
            self::DEPARTED => 'پرواز کرده',
            self::ARRIVED => 'به مقصد رسیده',
            self::DELAYED => 'با تأخیر',
            self::CANCELLED => 'لغو شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::SCHEDULED => 'info',
            self::BOARDING => 'primary',
            self::DEPARTED,self::ARRIVED => 'success',
            self::DELAYED => 'warning',
            self::CANCELLED => 'danger',
        };
    }
}
