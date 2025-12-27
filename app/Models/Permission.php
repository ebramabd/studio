<?php

namespace App\Models;

use Spatie\Permission\Models\Permission as SpatiePermission;

class Permission extends SpatiePermission
{
    /**
     * Allow mass assignment
     */
    protected $guarded = [];

    protected $guard_name = 'web';

    /**
     * Default guard name
     */
    protected $attributes = [
        'guard_name' => 'web',
    ];
}
