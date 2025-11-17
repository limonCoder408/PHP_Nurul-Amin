<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\PageRepositoryInterface;
use App\Http\Resources\PageResource;
use Illuminate\Http\Request;

class PageService
{
    public function __construct(protected PageRepositoryInterface $pageRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['is_active', 'order_by', 'order_direction']);
        $pages = $this->pageRepository->getAll($filters);

        return ServiceResponse::success('Pages retrieved successfully', ['pages' => PageResource::collection(collect($pages))], 200);
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['is_active', 'order_by', 'order_direction']);
        $paginated = $this->pageRepository->paginate($perPage, $filters);

        return ServiceResponse::success(
            'Pages retrieved successfully',
            [
                'pages' => PageResource::collection($paginated->items()),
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
        $page = $this->pageRepository->getById($id);

        if (!$page) {
            return ServiceResponse::error('Page not found', 404);
        }

        if (!empty($with)) {
            $page->load($with);
        }

        return ServiceResponse::success(
            'Page retrieved successfully',
            ['page' => new PageResource($page)],
            200
        );
    }

    public function getBySlug(string $slug, array $with = []): array
    {
        $page = $this->pageRepository->getBySlug($slug);

        if (!$page) {
            return ServiceResponse::error('Page not found', 404);
        }

        if (!empty($with)) {
            $page->load($with);
        }

        return ServiceResponse::success(
            'Page retrieved successfully',
            ['page' => new PageResource($page)],
            200
        );
    }

    public function create(array $data): array
    {
        $page = $this->pageRepository->create($data);
        return ServiceResponse::success(
            'Page created successfully',
            ['page' => new PageResource($page)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $page = $this->pageRepository->getById($id);
        if (!$page) {
            return ServiceResponse::error('Page not found', 404);
        }

        $updated = $this->pageRepository->update($id, $data);

        if (!$updated) {
            return ServiceResponse::error('Failed to update page', 500);
        }

        $page->refresh();

        return ServiceResponse::success(
            'Page updated successfully',
            ['page' => new PageResource($page)],
            200
        );
    }

    public function delete(int $id): array
    {
        $page = $this->pageRepository->getById($id);

        if (!$page) {
            return ServiceResponse::error('Page not found', 404);
        }

        $deleted = $this->pageRepository->delete($id);

        if (!$deleted) {
            return ServiceResponse::error('Failed to delete page', 500);
        }

        return ServiceResponse::success('Page deleted successfully', [], 200);
    }
}

