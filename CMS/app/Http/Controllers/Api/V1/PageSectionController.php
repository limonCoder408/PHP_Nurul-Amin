<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageSectionRequest;
use App\Http\Requests\UpdatePageSectionRequest;
use App\Services\Api\V1\PageSectionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class PageSectionController extends Controller
{
    public function __construct(protected PageSectionService $pageSectionService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->pageSectionService->paginate($request, $perPage);
            } else {
                $data = $this->pageSectionService->getAll($request);
            }
            
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageSectionController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving page sections', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StorePageSectionRequest $request): JsonResponse
    {
        try {
            $data = $this->pageSectionService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageSectionController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating page section', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->pageSectionService->getById($id, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageSectionController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving page section', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdatePageSectionRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->pageSectionService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageSectionController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating page section', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->pageSectionService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageSectionController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting page section', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

