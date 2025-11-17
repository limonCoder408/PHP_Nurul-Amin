<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreNavigationItemRequest;
use App\Http\Requests\UpdateNavigationItemRequest;
use App\Services\Api\V1\NavigationItemService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class NavigationItemController extends Controller
{
    public function __construct(protected NavigationItemService $navigationItemService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->navigationItemService->paginate($request, $perPage);
            } else {
                $data = $this->navigationItemService->getAll($request);
            }
            
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("NavigationItemController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving navigation items', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StoreNavigationItemRequest $request): JsonResponse
    {
        try {
            $data = $this->navigationItemService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("NavigationItemController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating navigation item', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->navigationItemService->getById($id, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("NavigationItemController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving navigation item', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdateNavigationItemRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->navigationItemService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("NavigationItemController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating navigation item', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->navigationItemService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("NavigationItemController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting navigation item', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

