<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\PageSectionRepositoryInterface;
use App\Http\Resources\PageSectionResource;
use Illuminate\Http\Request;

class PageSectionService
{
    public function __construct(protected PageSectionRepositoryInterface $pageSectionRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['page_id', 'type', 'is_active', 'order_by', 'order_direction']);
        $sections = $this->pageSectionRepository->getAll($filters);

        return ServiceResponse::success(
            'Page sections retrieved successfully',
            ['page_sections' => PageSectionResource::collection(collect($sections))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['page_id', 'type', 'is_active', 'order_by', 'order_direction']);
        $paginated = $this->pageSectionRepository->paginate($perPage, $filters);

        return ServiceResponse::success(
            'Page sections retrieved successfully',
            [
                'page_sections' => PageSectionResource::collection($paginated->items()),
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
        $section = $this->pageSectionRepository->getById($id);

        if (!$section) {
            return ServiceResponse::error('Page section not found', 404);
        }

        if (!empty($with)) {
            $section->load($with);
        }

        return ServiceResponse::success(
            'Page section retrieved successfully',
            ['page_section' => new PageSectionResource($section)],
            200
        );
    }

    public function create(array $data): array
    {
        $section = $this->pageSectionRepository->create($data);

        return ServiceResponse::success(
            'Page section created successfully',
            ['page_section' => new PageSectionResource($section)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $section = $this->pageSectionRepository->getById($id);

        if (!$section) {
            return ServiceResponse::error('Page section not found', 404);
        }

        $updated = $this->pageSectionRepository->update($id, $data);

        if (!$updated) {
            return ServiceResponse::error('Failed to update page section', 500);
        }

        $section->refresh();

        return ServiceResponse::success(
            'Page section updated successfully',
            ['page_section' => new PageSectionResource($section)],
            200
        );
    }

    public function delete(int $id): array
    {
        $section = $this->pageSectionRepository->getById($id);

        if (!$section) {
            return ServiceResponse::error('Page section not found', 404);
        }

        $deleted = $this->pageSectionRepository->delete($id);

        if (!$deleted) {
            return ServiceResponse::error('Failed to delete page section', 500);
        }

        return ServiceResponse::success('Page section deleted successfully', [], 200);
    }
}

