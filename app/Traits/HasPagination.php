<?php

namespace App\Traits;

use Illuminate\Pagination\LengthAwarePaginator;

trait HasPagination
{
    protected function formatPagination(LengthAwarePaginator $paginator): array
    {
        return [
            'per_page' => $paginator->perPage(),
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'total' => $paginator->total(),
        ];
    }
}
