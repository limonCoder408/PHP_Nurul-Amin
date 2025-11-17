<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MediaRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?Media;
    public function create(array $data): Media;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

