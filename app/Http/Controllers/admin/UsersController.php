<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\CreateUserRequest;
use App\Http\Requests\admin\UpdateUserRequest;
use App\Http\Requests\admin\UserDataTableRequest;
use App\Services\IRoleService;
use App\Services\UserService;
use App\Traits\HasPagination;


class UsersController extends Controller
{
    use HasPagination;

    private IRoleService $roleService;
    private UserService $userService;

    public function __construct(
        IRoleService $roleService,
        UserService $userService
    )
    {
        $this->roleService = $roleService;
        $this->userService = $userService;
    }

    public function index(UserDataTableRequest $request)
    {
        $roles = $this->roleService->getAllRoles();
        $users = $this->userService->getUsers($request);

        return inertia('Admin/Apps/Users/Index', [
            'title' => 'Users List',
            'breadcrumbs' => ["Users List"],
            'data' => $users->items(),
            'roles' => $roles,
            'pagination' => $this->formatPagination($users),
        ]);
    }

    public function store(CreateUserRequest $request)
    {
        $created = $this->userService->create($request->validated());

        return redirect()
            ->back()
            ->with([
                'success' => 'User added successfully.',
                'data' => $created,
            ]);
    }


    public function update(UpdateUserRequest $request, int $id)
    {
        $user = $this->userService->update($id , $request->validated());
        return redirect()
            ->back()
            ->with([
                'success' => 'User updated successfully.',
                'data' => $user,
            ]);
    }

    public function destroy(int $id)
    {
        $deleted = $this->userService->delete($id);

        if (!$deleted) {
            return redirect()
                ->back()
                ->with('error', 'your data not correct');

        }

        return redirect()
            ->back()
            ->with('success', 'user deleted successfully.');
    }

}
