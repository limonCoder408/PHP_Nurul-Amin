<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Services\Api\V1\PageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class PageController extends Controller
{
    public function __construct(protected PageService $pageService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->pageService->paginate($request, $perPage);
            } else {
                $data = $this->pageService->getAll($request);
            }

            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving pages', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StorePageRequest $request): JsonResponse
    {
        try {
            $data = $this->pageService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating page', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showBySlug(Request $request, string $slug): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->pageService->getBySlug($slug, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageController@showBySlug: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving page', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdatePageRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->pageService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("PageController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating page', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

}

