<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\NavigationItemRepositoryInterface;
use App\Models\NavigationItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NavigationItemRepository implements NavigationItemRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = NavigationItem::query();

        if (isset($filters['parent_id'])) {
            if ($filters['parent_id'] === null) {
                $query->root();
            } else {
                $query->where('parent_id', $filters['parent_id']);
            }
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
        $query = NavigationItem::query();

        if (isset($filters['parent_id'])) {
            if ($filters['parent_id'] === null) {
                $query->root();
            } else {
                $query->where('parent_id', $filters['parent_id']);
            }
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

    public function getById(int $id): ?NavigationItem
    {
        return NavigationItem::find($id);
    }

    public function getRootItems(): array
    {
        return NavigationItem::root()
            ->active()
            ->ordered()
            ->get()
            ->toArray();
    }

    public function getByParentId(int $parentId): array
    {
        return NavigationItem::where('parent_id', $parentId)
            ->active()
            ->ordered()
            ->get()
            ->toArray();
    }

    public function create(array $data): NavigationItem
    {
        return NavigationItem::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $item = $this->getById($id);
        if (!$item) {
            return false;
        }
        return $item->update($data);
    }

    public function delete(int $id): bool
    {
        $item = $this->getById($id);
        if (!$item) {
            return false;
        }
        return $item->delete();
    }
}

