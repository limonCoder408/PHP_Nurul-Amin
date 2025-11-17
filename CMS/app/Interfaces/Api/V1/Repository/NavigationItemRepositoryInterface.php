<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\NavigationItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface NavigationItemRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?NavigationItem;
    public function getRootItems(): array;
    public function getByParentId(int $parentId): array;
    public function create(array $data): NavigationItem;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

