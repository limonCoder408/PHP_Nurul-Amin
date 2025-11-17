<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\TherapyValue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface TherapyValueRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?TherapyValue;
    public function getBySlug(string $slug): ?TherapyValue;
    public function getByCategory(string $category): array;
    public function create(array $data): TherapyValue;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

