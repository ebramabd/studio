<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN = 'Admin';
    case MANAGER = 'Manager';
    case DEFAULT_USER = 'Default User';

    /**
     * @return array
     */
    public static function all(): array
    {
        return [
            self::ADMIN->value,
            self::DEFAULT_USER->value,
            self::MANAGER->value,
        ];
    }
}
