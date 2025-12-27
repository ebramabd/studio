<?php

namespace App\Services;

use App\Http\Requests\admin\UserDataTableRequest;
use App\Http\Requests\DataTableRequest;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService extends BaseService
{
    protected function getModel(): string
    {
        return User::class;
    }

    protected function query(array $validated): Builder
    {
        return parent::query($validated)
            ->with('roles:id,name');
    }

    public function getUsers(UserDataTableRequest $request)
    {
        $validated = $request->validatedWithDefaults();
        $columns = $request->selectedColumns();
        $searchableColumns = $request->searchableColumns();
        return $this->paginate($validated, $columns, $searchableColumns);
    }

    public function paginateFromRelationRequest(
        Relation $relation,
        DataTableRequest $request
    ): LengthAwarePaginator {
        return $this->paginateFromRelation(
            $relation,
            $request->validatedWithDefaults(),
            $request->selectedColumns(),
            $request->searchableColumns()
        );
    }

    public function create(array $data)
    {
        return DB::transaction(function () use ($data) {

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_number' => $data['phone_number'],
                'password' => Hash::make($data['password']),
            ]);

            $user->assignRole($data['role']);

            return $user->load('roles');
        });
    }

    public function update(int $id, array $data)
    {
        return DB::transaction(function () use ($id ,$data) {

            $user = User::find($id);

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone_number' => $data['phone_number'],
            ]);

            $user->syncRoles($data['role']);

            return $user->load('roles');
        });
    }

    public function delete(int $id)
    {
        return DB::transaction(function () use ($id) {

            $user = User::find($id);
            $user->syncRoles([]);

            return $user->delete();
        });
    }
}
