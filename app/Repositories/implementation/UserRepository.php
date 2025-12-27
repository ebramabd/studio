<?php
namespace App\Repositories\implementation;

use App\Models\User;
use App\Repositories\IUserRepository;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class UserRepository implements IUserRepository
{
    /**
     * @return Collection
     */
    public function getAll(): Collection
    {
        return User::with('roles:id,name')->select('id', 'name', 'email','phone_number','created_at')->orderBy('id','desc')->get();
    }

    public function findUserById(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * @param array $userData
     * @return User
     */
    public function create(array $userData): User
    {
        return User::create($userData);
    }

    /**
     * @param int $id
     * @param array $data
     * @return User|null
     */
    public function update(int $id, array $data): ?User
    {
        try {
            $user = $this->findUserById($id);

            $user->update($data);

            return $user;
        } catch (Exception $e) {

            return null;
        }
    }

    public function delete(int $id):bool
    {

        try {
            $user = $this->findUserById($id);
            $user->syncRoles([]);// Remove assigned roles before deleting

            return $user->delete();
        } catch (Exception $e) {
            return false;
        }
    }
}
