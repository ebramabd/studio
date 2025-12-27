<?php

namespace App\Services;

use App\Http\Requests\admin\RolesRequest;
use App\Http\Requests\DataTableRequest;
use App\Models\Role;
use Illuminate\Database\Eloquent\Builder;

class RolesService extends BaseService
{
    protected function getModel(): string
    {
        return Role::class;
    }

    public function getRoleById(RolesRequest $request, int|string $id)
    {
        $columns = $request->selectedColumns();

        return Role::query()
            ->select($columns)
            ->with([
                'permissions:id,name',
                'users:id,name,email,created_at'
            ])
            ->findOrFail($id);
    }
}
