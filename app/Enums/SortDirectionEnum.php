<?php

namespace App\Enums;
enum SortDirectionEnum: string
{
    case ASC = 'asc';
    case DESC = 'desc';

    /**
     * @return array
     */
    public static function all(): array
    {
        return array_column(SortDirectionEnum::cases(), 'value');
    }
}