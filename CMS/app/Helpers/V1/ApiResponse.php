<?php

namespace App\Helpers\V1;


class ApiResponse
{
    public static function success(string |array $message, mixed $data = [],  int $status = 200, $type = 'json')
    {
        return response()->json([
            'success' => true,
            'status' => $status,
            'message' => $message,
            'data' => (object) $data,
        ], $status);
    }

    public static function error(string | array $message,  int $status = 422, mixed $errors = null, $type = 'json')
    {
        return response()->json([
            'success' => false,
            'status' => $status,
            'message' => $message,
            'errors' => $errors,
            'data' => (object) [],
        ], $status);
    }

    public static function response(array $data, $type = 'json')
    {
        if (isset($data["success"]) && $data["success"]) {
            return self::success($data["message"], $data["data"], $data["status"], $type);
        }

        return self::error($data["message"], $data["status"], $data["data"], $type);
    }
}

