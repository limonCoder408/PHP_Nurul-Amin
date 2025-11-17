<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTherapyValueRequest;
use App\Http\Requests\UpdateTherapyValueRequest;
use App\Services\Api\V1\TherapyValueService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TherapyValueController extends Controller
{
    public function __construct(protected TherapyValueService $therapyValueService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->therapyValueService->paginate($request, $perPage);
            } else {
                $data = $this->therapyValueService->getAll($request);
            }
            
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("TherapyValueController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving therapy values', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StoreTherapyValueRequest $request): JsonResponse
    {
        try {
            $data = $this->therapyValueService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("TherapyValueController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating therapy value', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->therapyValueService->getById($id, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("TherapyValueController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving therapy value', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showBySlug(Request $request, string $slug): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->therapyValueService->getBySlug($slug, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("TherapyValueController@showBySlug: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving therapy value', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdateTherapyValueRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->therapyValueService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("TherapyValueController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating therapy value', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->therapyValueService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("TherapyValueController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting therapy value', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

