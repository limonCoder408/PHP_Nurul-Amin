<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\ContentBlockRepositoryInterface;
use App\Http\Resources\ContentBlockResource;
use Illuminate\Http\Request;

class ContentBlockService
{
    public function __construct(protected ContentBlockRepositoryInterface $contentBlockRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['page_section_id', 'type', 'is_active', 'order_by', 'order_direction']);
        $blocks = $this->contentBlockRepository->getAll($filters);

        return ServiceResponse::success('Content blocks retrieved successfully',
            ['content_blocks' => ContentBlockResource::collection(collect($blocks))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['page_section_id', 'type', 'is_active', 'order_by', 'order_direction']);
        $paginated = $this->contentBlockRepository->paginate($perPage, $filters);

        return ServiceResponse::success(
            'Content blocks retrieved successfully',
            [
                'content_blocks' => ContentBlockResource::collection($paginated->items()),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'per_page' => $paginated->perPage(),
                    'total' => $paginated->total(),
                ],
            ],
            200
        );
    }

    public function getById(int $id, array $with = []): array
    {
        $block = $this->contentBlockRepository->getById($id);

        if (!$block) {
            return ServiceResponse::error('Content block not found', 404);
        }

        if (!empty($with)) {
            $block->load($with);
        }

        return ServiceResponse::success(
            'Content block retrieved successfully',
            ['content_block' => new ContentBlockResource($block)],
            200
        );
    }

    public function create(array $data): array
    {
        $block = $this->contentBlockRepository->create($data);

        return ServiceResponse::success(
            'Content block created successfully',
            ['content_block' => new ContentBlockResource($block)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $block = $this->contentBlockRepository->getById($id);

        if (!$block) {
            return ServiceResponse::error('Content block not found', 404);
        }

        $updated = $this->contentBlockRepository->update($id, $data);
        if (!$updated) {
            return ServiceResponse::error('Failed to update content block', 500);
        }

        $block->refresh();

        return ServiceResponse::success(
            'Content block updated successfully',
            ['content_block' => new ContentBlockResource($block)],
            200
        );
    }

    public function delete(int $id): array
    {
        $block = $this->contentBlockRepository->getById($id);

        if (!$block) {
            return ServiceResponse::error('Content block not found', 404);
        }

        $deleted = $this->contentBlockRepository->delete($id);

        if (!$deleted) {
            return ServiceResponse::error('Failed to delete content block', 500);
        }

        return ServiceResponse::success('Content block deleted successfully', [], 200);
    }
}



