<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\TherapyValueRepositoryInterface;
use App\Models\TherapyValue;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TherapyValueRepository implements TherapyValueRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = TherapyValue::query();

        if (isset($filters['category'])) {
            $query->byCategory($filters['category']);
        }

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
        $query = TherapyValue::query();

        if (isset($filters['category'])) {
            $query->byCategory($filters['category']);
        }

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

    public function getById(int $id): ?TherapyValue
    {
        return TherapyValue::find($id);
    }

    public function getBySlug(string $slug): ?TherapyValue
    {
        return TherapyValue::where('slug', $slug)->first();
    }

    public function getByCategory(string $category): array
    {
        return TherapyValue::byCategory($category)
            ->ordered()
            ->get()
            ->toArray();
    }

    public function create(array $data): TherapyValue
    {
        return TherapyValue::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $value = $this->getById($id);
        if (!$value) {
            return false;
        }
        return $value->update($data);
    }

    public function delete(int $id): bool
    {
        $value = $this->getById($id);
        if (!$value) {
            return false;
        }
        return $value->delete();
    }
}

