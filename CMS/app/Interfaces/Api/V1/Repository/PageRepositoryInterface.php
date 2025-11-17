<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface PageRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?Page;
    public function getBySlug(string $slug): ?Page;
    public function create(array $data): Page;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

