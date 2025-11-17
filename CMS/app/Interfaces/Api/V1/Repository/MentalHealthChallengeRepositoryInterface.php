<?php

namespace App\Interfaces\Api\V1\Repository;

use App\Models\MentalHealthChallenge;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface MentalHealthChallengeRepositoryInterface
{
    public function getAll(array $filters = []): array;
    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator;
    public function getById(int $id): ?MentalHealthChallenge;
    public function getBySlug(string $slug): ?MentalHealthChallenge;
    public function create(array $data): MentalHealthChallenge;
    public function update(int $id, array $data): bool;
    public function delete(int $id): bool;
}

