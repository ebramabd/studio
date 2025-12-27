<?php
namespace App\Services\implementation;

use App\Dto\CreateUserDto;
use App\Dto\UpdateUserDto;
use App\Enums\PermissionEnum;
use App\Enums\RoleEnum;
use App\Models\User;
use App\Repositories\IUserRepository;
use App\Services\IUserService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Yajra\DataTables\DataTables;

class UserService implements IUserService
{
    /**
     * @var IUserRepository
     */
    private IUserRepository $userRepository;

    /**
     * @param IUserRepository $userRepository
     */
    public function __construct(IUserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    /**
     * @return Collection
     * @throws \Exception
     */
    public function getUsersData():Collection
    {
        // get users order by id desc
        return $users = $this->userRepository->getAll();
    }

    /**
     * @param int $id
     * @return User|null
     */
    public function findUser(int $id): ?User
    {
        return $this->userRepository->findUserById($id);
    }

    /**
     * @param CreateUserDto $dto
     * @return User|null
     */
    public function createUser(CreateUserDto $dto): ?User
    {
        try {
            $data = [
                'name' => $dto->getName(),
                'email' => $dto->getEmail(),
                'phone_number' => $dto->getPhoneNumber(),
                'password' => $dto->getPassword(),
            ];

            $user = $this->userRepository->create($data);
            $user->assignRole($dto->getRole());

            return $user;
        } catch (\Exception $e) {

            return null;
        }
    }

    /**
     * @param int $id
     * @param UpdateUserDto $dto
     * @return bool
     */
    public function updateUser(int $id, UpdateUserDto $dto): bool
    {
        try {
            $data = [
                'name' => $dto->getName(),
                'email' => $dto->getEmail(),
                'phone_number' => $dto->getPhoneNumber(),
            ];

            $user = $this->userRepository->update($id, $data);
            $user->syncRoles($dto->getRole());

            return true;
        } catch (\Exception $e) {

            return false;
        }
    }

    /**
     * @param int $id
     * @return bool
     */
    public function deleteUser(int $id): bool
    {
        return $this->userRepository->delete($id);
    }
}
