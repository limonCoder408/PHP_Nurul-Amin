<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\MediaRepositoryInterface;
use App\Models\Media;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class MediaRepository implements MediaRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = Media::query();

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
        }

        if (isset($filters['collection'])) {
            $query->byCollection($filters['collection']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        } else {
            $query->active();
        }

        if (isset($filters['order_by'])) {
            $query->orderBy($filters['order_by'], $filters['order_direction'] ?? 'asc');
        } else {
            $query->orderBy('order')->orderBy('created_at', 'desc');
        }

        return $query->get()->toArray();
    }

    public function paginate(int $perPage = 15, array $filters = []): LengthAwarePaginator
    {
        $query = Media::query();

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
        }

        if (isset($filters['collection'])) {
            $query->byCollection($filters['collection']);
        }

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        } else {
            $query->active();
        }

        if (isset($filters['order_by'])) {
            $query->orderBy($filters['order_by'], $filters['order_direction'] ?? 'asc');
        } else {
            $query->orderBy('order')->orderBy('created_at', 'desc');
        }

        return $query->paginate($perPage);
    }

    public function getById(int $id): ?Media
    {
        return Media::find($id);
    }

    public function create(array $data): Media
    {
        return Media::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $media = $this->getById($id);
        if (!$media) {
            return false;
        }
        return $media->update($data);
    }

    public function delete(int $id): bool
    {
        $media = $this->getById($id);
        if (!$media) {
            return false;
        }
        return $media->delete();
    }
}

