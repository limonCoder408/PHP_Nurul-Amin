<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\UserRepositoryInterface as RepositoryUserInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function __construct(protected RepositoryUserInterface $userRepository) {}

    /**
     * Get all users
     * @return array
     */
    public function getAllUsers(): array
    {
        $users = $this->userRepository->getAllUsers();
        return ServiceResponse::success('Users retrieved successfully', ['users' => $users]);
    }

    /**
     * Get user by ID
     * @param int $userId
     * @return array
     */
    public function getUserById(int $userId): array
    {
        $user = $this->userRepository->getUserById($userId);
        
        if (!$user) {
            return ServiceResponse::error('User not found', 404);
        }

        return ServiceResponse::success('User retrieved successfully', ['user' => $user]);
    }

    /**
     * Register a new user
     * @param array $data
     * @return array
     */
    public function register(array $data): array
    {
        $validated = validator($data, [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ])->validate();

        $user = $this->userRepository->create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $token = $user->createToken('auth-token')->plainTextToken;

        return ServiceResponse::success('User registered successfully', [
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Login user
     * @param array $data
     * @return array
     */
    public function login(array $data): array
    {
        $validated = validator($data, [
            'email' => 'required|email',
            'password' => 'required',
        ])->validate();

        $user = $this->userRepository->findByEmail($validated['email']);

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return ServiceResponse::error('Invalid credentials', 401);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return ServiceResponse::success('Login successful', [
            'user' => $user,
            'token' => $token,
        ]);
    }

    /**
     * Get current authenticated user
     * @param User|null $user
     * @return array
     */
    public function getCurrentUser(?User $user): array
    {
        if (!$user) {
            return ServiceResponse::error('User not authenticated', 401);
        }

        return ServiceResponse::success('User retrieved successfully', ['user' => $user]);
    }

    /**
     * Logout user
     * @param User|null $user
     * @return array
     */
    public function logout(?User $user): array
    {
        if ($user) {
            $user->currentAccessToken()?->delete();
        }

        return ServiceResponse::success('Logged out successfully');
    }
}

