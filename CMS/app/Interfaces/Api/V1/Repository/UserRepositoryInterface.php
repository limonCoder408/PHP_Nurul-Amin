<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\User;

interface UserRepositoryInterface
{
    public function getAllUsers(): array;

    public function getUserById(int $userId): mixed;

    public function create(array $data): User;

    public function findByEmail(string $email): ?User;
}

