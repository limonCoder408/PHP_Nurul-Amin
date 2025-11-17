<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\UserRepositoryInterface;
use App\Models\User;

class UserRepository implements UserRepositoryInterface
{
    public function getAllUsers(): array
    {
        $users = User::select('id', 'name', 'email', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return $users->toArray();
    }

    public function getUserById(int $userId): mixed
    {
        return User::where('id', $userId)
            ->select('id', 'name', 'email', 'created_at')
            ->first();
    }

    public function create(array $data): User
    {
        return User::create($data);
    }

    public function findByEmail(string $email): ?User
    {
        return User::where('email', $email)->first();
    }
}

