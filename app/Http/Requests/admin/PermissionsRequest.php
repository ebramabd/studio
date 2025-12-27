<?php

namespace App\Http\Requests\admin;

use App\Http\Requests\DataTableRequest;
use Illuminate\Foundation\Http\FormRequest;

class PermissionsRequest extends DataTableRequest
{
    protected array $columns = [
        'id',
        'name',
        'guard_name',
        'created_at',
        'updated_at'
    ];
}
