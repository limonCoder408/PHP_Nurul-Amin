<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\PageSection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PageSectionRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?PageSection;
    public function getByPageId(int $pageId): array;
    public function create(array $data): PageSection;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

