<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContentBlockRequest;
use App\Http\Requests\UpdateContentBlockRequest;
use App\Services\Api\V1\ContentBlockService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class ContentBlockController extends Controller
{
    public function __construct(protected ContentBlockService $contentBlockService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->contentBlockService->paginate($request, $perPage);
            } else {
                $data = $this->contentBlockService->getAll($request);
            }
            
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("ContentBlockController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving content blocks', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StoreContentBlockRequest $request): JsonResponse
    {
        try {
            $data = $this->contentBlockService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("ContentBlockController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating content block', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->contentBlockService->getById($id, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("ContentBlockController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving content block', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdateContentBlockRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->contentBlockService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("ContentBlockController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating content block', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->contentBlockService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("ContentBlockController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting content block', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

