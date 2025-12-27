<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\RolesRequest;
use App\Http\Requests\admin\StoreRoleRequest;
use App\Http\Requests\admin\UpdateRoleRequest;
use App\Http\Requests\admin\UserDataTableRequest;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use App\Services\RolesService;
use App\Services\UserService;
use App\Traits\HasPagination;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class RolesController extends Controller
{
    use HasPagination;

    protected RolesService $rolesService;
    protected UserService $userService;

    public function __construct(RolesService $rolesService, UserService $userService)
    {
        $this->rolesService = $rolesService;
        $this->userService  = $userService;
    }

    public function index(): Response
    {
        return inertia()->render('Admin/Roles/Index', [
            'roles' => Role::with('permissions')
                ->withCount('users')
                ->get(),
            'formattedPermissions' => $this->getFormattedPermissions(),
            'permissions' => auth()->user()
                ->getAllPermissions()
                ->pluck('name'),
        ]);

        /*return inertia('Admin/Roles/Index', [
            'title' => 'Users List',
            'breadcrumbs' => ["Users List"],
            'data' => $users,
            'roles' => $roles
        ]);*/
    }

    public function store(StoreRoleRequest $request)
    {
        $data = $request->validated();

        $role = Role::create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        if (!empty($data['permissions'])) {
            $role->syncPermissions($data['permissions']);
        }

        // Load relationships and counts
        $role->load('permissions');
        $role->loadCount('users');

        // dd($role);

        return redirect()->back()->with([
            'success' => 'Role updated successfully!',
            'data' => $role
        ]);
    }

    /**
     * Show role details
     */
    public function show(UserDataTableRequest $userRequest, RolesRequest $request, string $id): Response
    {
        $role      = $this->rolesService->getRoleById($request, $id);
        $users     = $this->userService->paginateFromRelationRequest($role->users(), $userRequest);

        return inertia()->render('Admin/Roles/Show', [
            'role'       => $role,
            'users'      => $users->items(),
            'pagination' => $this->formatPagination($users),
        ]);
    }

    /**
     * Get users assigned to a role (AJAX)
     */
    public function getSpecificRoleUsersData(string $id): JsonResponse
    {
        $role = Role::findOrFail($id);

        return response()->json([
            'success' => true,
            'users' => $role->users()->select('id', 'name', 'email')->get(),
        ]);
    }

    /**
     * Remove user from role
     */
    public function deleteUsersAssignedToRole(string $roleId, string $userId): \Illuminate\Http\RedirectResponse
    {
        $role = Role::findOrFail($roleId);
        $user = User::findOrFail($userId);

        $user->removeRole($role);

        return back()->with('success', 'User removed from role successfully.');
    }

    /**
     * Get role data for edit modal (AJAX)
     */
    public function edit(string $id): JsonResponse
    {
        $role = Role::with('permissions')->find($id);

        if (!$role) {
            return response()->json([
                'success' => false,
                'message' => 'Role not found',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'role' => $role,
            'permissions' => Permission::all(),
            'assigned_permissions' => $role->permissions->pluck('id'),
            'formatted_permissions' => $this->getFormattedPermissions(),
        ]);
    }

    /**
     * Update role
     */
    public function update(UpdateRoleRequest $request, string $id)
    {
        $role = Role::findOrFail($id);
        $data = $request->validated();

        $role->update([
            'name' => $data['name'],
        ]);

        $role->syncPermissions($data['permissions'] ?? []);

        // Load relationships and counts
        $role->load('permissions');
        $role->loadCount('users');

        return redirect()->back()->with([
            'success' => 'Role updated successfully!',
            'data' => $role
        ]);
    }

    /**
     * Delete role (soft or force)
     */
    public function destroy(Request $request, string $id)
    {
        $forceDelete = (bool) $request->input('force', false);
        $role = Role::findOrFail($id);

        $forceDelete
            ? $role->forceDelete()
            : $role->delete();

        return redirect()
            ->back()
            ->with('success', 'Role deleted successfully!');
    }

    /**
     * Format permissions for UI
     */
    private function getFormattedPermissions(): Collection
    {
        $permissions = Permission::all();

        // Group by the last word in the permission name
        $groupedPermissions = $permissions->groupBy(function ($permission) {
            $words = explode(' ', $permission->name);
            return array_pop($words); // last word = category
        });

        // Trim redundant words
        return $groupedPermissions->map(function ($permissions, $category) {
            return $permissions->map(function ($permission) use ($category) {
                return [
                    'id' => $permission->id,
                    'name' => Str::replace(" $category", '', $permission->name),
                ];
            });
        });
    }
}
