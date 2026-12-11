<?php

namespace App\Enums;

enum ServiceStatus: int
{
    case INACTIVE = 0;
    case ACTIVE = 1;

    public function title(): string
    {
        return match ($this) {
            self::INACTIVE => 'غیرفعال',
            self::ACTIVE => 'فعال',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::INACTIVE => 'secondary',
            self::ACTIVE => 'success',
        };
    }
}
