<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\ContentBlock;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface ContentBlockRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?ContentBlock;
    public function getByPageSectionId(int $pageSectionId): array;
    public function create(array $data): ContentBlock;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

