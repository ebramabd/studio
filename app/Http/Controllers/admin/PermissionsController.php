<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\PermissionsRequest;
use App\Http\Requests\admin\StorePermissionRequest;
use App\Services\IPermissionService;
use App\Services\PermissionsService;
use App\Traits\HasPagination;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use App\Models\Permission;
use Symfony\Component\HttpFoundation\Response;

class PermissionsController extends Controller
{
    use HasPagination;

    protected IPermissionService $permissionService;

    protected PermissionsService $permissionsService;

    public function __construct(IPermissionService $permissionService, PermissionsService $permissionsService)
    {
        $this->permissionService  = $permissionService;
        $this->permissionsService = $permissionsService;
    }

    public function index(PermissionsRequest $request): \Inertia\Response|\Inertia\ResponseFactory
    {
        $permissions = $this->permissionsService->getPermissions($request);

        return inertia('Admin/Permissions/Index', [
            'permissions' => $permissions->items(),
            'pagination'  => $this->formatPagination($permissions),
        ]);
    }

    /**
     * @return JsonResponse
     */
    public function getPermissionsDatatable(): JsonResponse
    {
        return $this->permissionService->getPermissionsDatatable();
    }

    /**
     * @param StorePermissionRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StorePermissionRequest $request): \Illuminate\Http\RedirectResponse
    {
        $dto = $request->getDto();
        $stored = $this->permissionService->storePermission($dto);

        return redirect()->back()->with([
            'success' => 'Role updated successfully!',
            'data' => $stored
        ]);
    }

    /**
     * @param string $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(string $id): \Illuminate\Http\RedirectResponse
    {
        $deleted = $this->permissionService->deletePermission($id);

        if (!$deleted) {
            return redirect()
                ->back()
                ->with([
                    'success' => false,
                    'message' => 'This permission cannot be deleted because it is already in use!'
                ]);
        }

        return redirect()
            ->back()
            ->with([
                'success' => true,
                'message' => 'Permission deleted successfully!'
            ]);
    }
}
