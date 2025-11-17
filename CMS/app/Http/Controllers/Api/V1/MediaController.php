<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Services\Api\V1\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class MediaController extends Controller
{
    public function __construct(protected MediaService $mediaService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->mediaService->paginate($request, $perPage);
            } else {
                $data = $this->mediaService->getAll($request);
            }

            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MediaController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving media', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        try {
            $data = $this->mediaService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MediaController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating media', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $data = $this->mediaService->getById($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MediaController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving media', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdateMediaRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->mediaService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MediaController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating media', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->mediaService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MediaController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting media', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

