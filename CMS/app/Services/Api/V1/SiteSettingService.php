<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\SiteSettingRepositoryInterface;
use App\Http\Resources\SiteSettingResource;
use Illuminate\Http\Request;

class SiteSettingService
{
    public function __construct(protected SiteSettingRepositoryInterface $siteSettingRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['group', 'type', 'order_by', 'order_direction']);
        $settings = $this->siteSettingRepository->getAll($filters);
        
        return ServiceResponse::success(
            'Site settings retrieved successfully',
            ['site_settings' => SiteSettingResource::collection(collect($settings))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['group', 'type', 'order_by', 'order_direction']);
        $paginated = $this->siteSettingRepository->paginate($perPage, $filters);
        
        return ServiceResponse::success(
            'Site settings retrieved successfully',
            [
                'site_settings' => SiteSettingResource::collection($paginated->items()),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'per_page' => $paginated->perPage(),
                    'total' => $paginated->total(),
                ],
            ],
            200
        );
    }

    public function getById(int $id): array
    {
        $setting = $this->siteSettingRepository->getById($id);
        
        if (!$setting) {
            return ServiceResponse::error('Site setting not found', 404);
        }

        return ServiceResponse::success(
            'Site setting retrieved successfully',
            ['site_setting' => new SiteSettingResource($setting)],
            200
        );
    }

    public function getByKey(string $key): array
    {
        $setting = $this->siteSettingRepository->getByKey($key);
        
        if (!$setting) {
            return ServiceResponse::error('Site setting not found', 404);
        }

        return ServiceResponse::success(
            'Site setting retrieved successfully',
            ['site_setting' => new SiteSettingResource($setting)],
            200
        );
    }

    public function getByGroup(string $group): array
    {
        $settings = $this->siteSettingRepository->getByGroup($group);
        
        return ServiceResponse::success(
            'Site settings retrieved successfully',
            ['site_settings' => SiteSettingResource::collection(collect($settings))],
            200
        );
    }

    public function create(array $data): array
    {
        $setting = $this->siteSettingRepository->create($data);
        
        return ServiceResponse::success(
            'Site setting created successfully',
            ['site_setting' => new SiteSettingResource($setting)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $setting = $this->siteSettingRepository->getById($id);
        
        if (!$setting) {
            return ServiceResponse::error('Site setting not found', 404);
        }

        $updated = $this->siteSettingRepository->update($id, $data);
        
        if (!$updated) {
            return ServiceResponse::error('Failed to update site setting', 500);
        }

        $setting->refresh();
        
        return ServiceResponse::success(
            'Site setting updated successfully',
            ['site_setting' => new SiteSettingResource($setting)],
            200
        );
    }

    public function delete(int $id): array
    {
        $setting = $this->siteSettingRepository->getById($id);
        
        if (!$setting) {
            return ServiceResponse::error('Site setting not found', 404);
        }

        $deleted = $this->siteSettingRepository->delete($id);
        
        if (!$deleted) {
            return ServiceResponse::error('Failed to delete site setting', 500);
        }

        return ServiceResponse::success('Site setting deleted successfully', [], 200);
    }
}

