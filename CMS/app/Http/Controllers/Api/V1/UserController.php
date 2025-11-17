<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\Api\V1\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    public function getAllUsers(): JsonResponse
    {
        try {
            $data = $this->userService->getAllUsers();
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("UserController@getAllUsers: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving users', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function register(Request $request): JsonResponse
    {
        try {
            $data = $this->userService->register($request->all());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("UserController@register: ", [$error]);
            return ApiResponse::error('An error occurred while registering user', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function login(Request $request): JsonResponse
    {
        try {
            $data = $this->userService->login($request->all());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("UserController@login: ", [$error]);
            return ApiResponse::error('An error occurred while logging in', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout(Request $request): JsonResponse
    {
        try {
            $data = $this->userService->logout($request->user());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("UserController@logout: ", [$error]);
            return ApiResponse::error('An error occurred while logging out', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

