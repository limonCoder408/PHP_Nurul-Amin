<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\PageRepositoryInterface;
use App\Models\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PageRepository implements PageRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = Page::query();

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
        $query = Page::query();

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

    public function getById(int $id): ?Page
    {
        return Page::find($id);
    }

    public function getBySlug(string $slug): ?Page
    {
        return Page::where('slug', $slug)->first();
    }

    public function create(array $data): Page
    {
        return Page::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $page = $this->getById($id);
        if (!$page) {
            return false;
        }
        return $page->update($data);
    }

    public function delete(int $id): bool
    {
        $page = $this->getById($id);
        if (!$page) {
            return false;
        }
        return $page->delete();
    }
}

