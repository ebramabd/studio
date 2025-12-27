<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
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

    /**
     * Users that belong to this role
     */
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'model_has_roles',
            'role_id',
            'model_id'
        )->wherePivot('model_type', User::class);
    }
}
