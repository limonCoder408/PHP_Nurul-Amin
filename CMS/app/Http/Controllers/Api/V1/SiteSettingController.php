<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSiteSettingRequest;
use App\Http\Requests\UpdateSiteSettingRequest;
use App\Services\Api\V1\SiteSettingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class SiteSettingController extends Controller
{
    public function __construct(protected SiteSettingService $siteSettingService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->siteSettingService->paginate($request, $perPage);
            } else {
                $data = $this->siteSettingService->getAll($request);
            }
            
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("SiteSettingController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving site settings', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StoreSiteSettingRequest $request): JsonResponse
    {
        try {
            $data = $this->siteSettingService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("SiteSettingController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating site setting', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $data = $this->siteSettingService->getById($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("SiteSettingController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving site setting', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showByKey(string $key): JsonResponse
    {
        try {
            $data = $this->siteSettingService->getByKey($key);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("SiteSettingController@showByKey: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving site setting', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdateSiteSettingRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->siteSettingService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("SiteSettingController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating site setting', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->siteSettingService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("SiteSettingController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting site setting', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

