<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\SiteSettingRepositoryInterface;
use App\Models\SiteSetting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SiteSettingRepository implements SiteSettingRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = SiteSetting::query();

        if (isset($filters['group'])) {
            $query->byGroup($filters['group']);
        }

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
        }

        if (isset($filters['order_by'])) {
            $query->orderBy($filters['order_by'], $filters['order_direction'] ?? 'asc');
        } else {
            $query->orderBy('group')->orderBy('key');
        }

        return $query->get()->toArray();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = SiteSetting::query();

        if (isset($filters['group'])) {
            $query->byGroup($filters['group']);
        }

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
        }

        if (isset($filters['order_by'])) {
            $query->orderBy($filters['order_by'], $filters['order_direction'] ?? 'asc');
        } else {
            $query->orderBy('group')->orderBy('key');
        }

        return $query->paginate($perPage);
    }

    public function getById(int $id): ?SiteSetting
    {
        return SiteSetting::find($id);
    }

    public function getByKey(string $key): ?SiteSetting
    {
        return SiteSetting::where('key', $key)->first();
    }

    public function getByGroup(string $group): array
    {
        return SiteSetting::byGroup($group)
            ->orderBy('key')
            ->get()
            ->toArray();
    }

    public function create(array $data): SiteSetting
    {
        return SiteSetting::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $setting = $this->getById($id);
        if (!$setting) {
            return false;
        }
        return $setting->update($data);
    }

    public function delete(int $id): bool
    {
        $setting = $this->getById($id);
        if (!$setting) {
            return false;
        }
        return $setting->delete();
    }
}

