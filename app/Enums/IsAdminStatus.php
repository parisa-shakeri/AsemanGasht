<?php

namespace App\Enums;

enum IsAdminStatus: int
{
    case USER = 0;
    case ADMIN = 1;

    public function title(): string
    {
        return match ($this) {
            self::USER => 'کاربر عادی',
            self::ADMIN => 'مدیر',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::USER => 'secondary',
            self::ADMIN => 'success',
        };
    }
}
