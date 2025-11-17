<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\SiteSetting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SiteSettingRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?SiteSetting;
    public function getByKey(string $key): ?SiteSetting;
    public function getByGroup(string $group): array;
    public function create(array $data): SiteSetting;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

