<?php

namespace App\Helpers\V1;

class ServiceResponse
{
    public static function success(string $message, mixed $data = null, int $status = 200): array
    {
        return [
            'success' => true,
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ];
    }

    public static function error(string $message, int $status = 422, mixed $data = null): array
    {
        return [
            'success' => false,
            'status' => $status,
            'message' => $message,
            'data' => $data,
        ];
    }
}

