<?php

namespace App\Services;

use App\Http\Requests\admin\PermissionsRequest;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Permission;

class PermissionsService extends BaseService
{
    protected function getModel(): string
    {
        return Permission::class;
    }

    protected function query(array $validated): Builder
    {
        return parent::query($validated)
            ->with('roles:id,name');
    }

    // You can add extra public method for specific use
    public function getPermissions(PermissionsRequest $request)
    {
        $validated = $request->validatedWithDefaults();
        $columns = $request->selectedColumns();
        $searchableColumns = $request->searchableColumns();
        return $this->paginate($validated, $columns, $searchableColumns);
    }
}
