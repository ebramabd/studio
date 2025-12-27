<?php

namespace App\Http\Requests\admin;

use App\Http\Requests\DataTableRequest;
use Illuminate\Foundation\Http\FormRequest;

class UserDataTableRequest extends DataTableRequest
{
    protected array $columns = [
        'id',
        'name',
        'email',
        'phone_number',
        'created_at',
    ];
}
