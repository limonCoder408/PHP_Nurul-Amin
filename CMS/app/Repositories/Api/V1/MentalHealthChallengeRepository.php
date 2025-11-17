<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\MentalHealthChallengeRepositoryInterface;
use App\Models\MentalHealthChallenge;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class MentalHealthChallengeRepository implements MentalHealthChallengeRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = MentalHealthChallenge::query();

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        } else {
            $query->active();
        }

        if (isset($filters['order_by'])) {
            $query->orderBy($filters['order_by'], $filters['order_direction'] ?? 'asc');
        } else {
            $query->ordered();
        }

        return $query->get()->toArray();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = MentalHealthChallenge::query();

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        } else {
            $query->active();
        }

        if (isset($filters['order_by'])) {
            $query->orderBy($filters['order_by'], $filters['order_direction'] ?? 'asc');
        } else {
            $query->ordered();
        }

        return $query->paginate($perPage);
    }

    public function getById(int $id): ?MentalHealthChallenge
    {
        return MentalHealthChallenge::find($id);
    }

    public function getBySlug(string $slug): ?MentalHealthChallenge
    {
        return MentalHealthChallenge::where('slug', $slug)->first();
    }

    public function create(array $data): MentalHealthChallenge
    {
        return MentalHealthChallenge::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $challenge = $this->getById($id);
        if (!$challenge) {
            return false;
        }
        return $challenge->update($data);
    }

    public function delete(int $id): bool
    {
        $challenge = $this->getById($id);
        if (!$challenge) {
            return false;
        }
        return $challenge->delete();
    }
}

