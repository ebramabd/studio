<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

interface IUserRepository
{
    /**
     * @return Collection
     */
    public function getAll(): Collection;

    /**
     * @param int $id
     * @return User|null
     */
    public function findUserById(int $id): ?User;

    /**
     * @param array $userData
     * @return User
     */
    public function create(array $userData): User;

    /**
     * @param int $id
     * @param array $data
     * @return User|null
     */
    public function update(int $id , array $data): ?User;

    /**
     * @param int $id
     * @return bool
     */
    public function delete(int $id): bool;
}
