<?php

namespace App\Enums;

enum MessageStatus: int
{
    case UNREAD = 0;
    case READ = 1;
    case REPLIED = 2;
    case ARCHIVED = 3;

    public function title(): string
    {
        return match ($this) {
            self::UNREAD => 'خوانده‌نشده',
            self::READ => 'خوانده‌شده',
            self::REPLIED => 'پاسخ داده‌شده',
            self::ARCHIVED => 'بایگانی‌شده',
        };
    }

    public function badgeColor(): string
    {
        return match ($this) {
            self::UNREAD => 'warning',
            self::READ => 'info',
            self::REPLIED => 'success',
            self::ARCHIVED => 'secondary',
        };
    }
}
