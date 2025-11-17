<?php

namespace App\Repositories\Api\V1;

use App\Interfaces\Api\V1\Repository\ContentBlockRepositoryInterface;
use App\Models\ContentBlock;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ContentBlockRepository implements ContentBlockRepositoryInterface
{
    public function getAll(array $filters = []): array
    {
        $query = ContentBlock::query();

        if (isset($filters['page_section_id'])) {
            $query->where('page_section_id', $filters['page_section_id']);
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
        $query = ContentBlock::query();

        if (isset($filters['page_section_id'])) {
            $query->where('page_section_id', $filters['page_section_id']);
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

    public function getById(int $id): ?ContentBlock
    {
        return ContentBlock::find($id);
    }

    public function getByPageSectionId(int $pageSectionId): array
    {
        return ContentBlock::where('page_section_id', $pageSectionId)
            ->ordered()
            ->get()
            ->toArray();
    }

    public function create(array $data): ContentBlock
    {
        return ContentBlock::create($data);
    }

    public function update(int $id, array $data): bool
    {
        $contentBlock = $this->getById($id);
        if (!$contentBlock) {
            return false;
        }
        return $contentBlock->update($data);
    }

    public function delete(int $id): bool
    {
        $contentBlock = $this->getById($id);
        if (!$contentBlock) {
            return false;
        }
        return $contentBlock->delete();
    }
}

