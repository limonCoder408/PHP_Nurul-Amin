<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\PageSectionRepositoryInterface;
use App\Models\PageSection;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PageSectionRepository implements PageSectionRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = PageSection::query();

        if (isset($filters['page_id'])) {
            $query->where('page_id', $filters['page_id']);
        }

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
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
        $query = PageSection::query();

        if (isset($filters['page_id'])) {
            $query->where('page_id', $filters['page_id']);
        }

        if (isset($filters['type'])) {
            $query->byType($filters['type']);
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

    public function getById(int $id): ?PageSection
    {
        return PageSection::find($id);
    }

    public function getByPageId(int $pageId): array
    {
        return PageSection::where('page_id', $pageId)
            ->ordered()
            ->get()
            ->toArray();
    }

    public function create(array $data): PageSection
    {
        return PageSection::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $pageSection = $this->getById($id);
        if (!$pageSection) {
            return false;
        }
        return $pageSection->update($data);
    }

    public function delete(int $id): bool
    {
        $pageSection = $this->getById($id);
        if (!$pageSection) {
            return false;
        }
        return $pageSection->delete();
    }
}

