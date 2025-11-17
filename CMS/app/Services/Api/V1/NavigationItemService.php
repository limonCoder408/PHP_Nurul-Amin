<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\NavigationItemRepositoryInterface;
use App\Http\Resources\NavigationItemResource;
use Illuminate\Http\Request;

class NavigationItemService
{
    public function __construct(protected NavigationItemRepositoryInterface $navigationItemRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['parent_id', 'type', 'is_active', 'order_by', 'order_direction']);
        $items = $this->navigationItemRepository->getAll($filters);

        return ServiceResponse::success(
            'Navigation items retrieved successfully',
            ['navigation_items' => NavigationItemResource::collection(collect($items))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['parent_id', 'type', 'is_active', 'order_by', 'order_direction']);
        $paginated = $this->navigationItemRepository->paginate($perPage, $filters);

        return ServiceResponse::success(
            'Navigation items retrieved successfully',
            [
                'navigation_items' => NavigationItemResource::collection($paginated->items()),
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
        $item = $this->navigationItemRepository->getById($id);

        if (!$item) {
            return ServiceResponse::error('Navigation item not found', 404);
        }

        if (!empty($with)) {
            $item->load($with);
        }

        return ServiceResponse::success(
            'Navigation item retrieved successfully',
            ['navigation_item' => new NavigationItemResource($item)],
            200
        );
    }

    public function create(array $data): array
    {
        $item = $this->navigationItemRepository->create($data);

        return ServiceResponse::success(
            'Navigation item created successfully',
            ['navigation_item' => new NavigationItemResource($item)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $item = $this->navigationItemRepository->getById($id);

        if (!$item) {
            return ServiceResponse::error('Navigation item not found', 404);
        }

        $updated = $this->navigationItemRepository->update($id, $data);

        if (!$updated) {
            return ServiceResponse::error('Failed to update navigation item', 500);
        }

        $item->refresh();

        return ServiceResponse::success(
            'Navigation item updated successfully',
            ['navigation_item' => new NavigationItemResource($item)],
            200
        );
    }

    public function delete(int $id): array
    {
        $item = $this->navigationItemRepository->getById($id);
        if (!$item) {
            return ServiceResponse::error('Navigation item not found', 404);
        }

        $deleted = $this->navigationItemRepository->delete($id);
        if (!$deleted) {
            return ServiceResponse::error('Failed to delete navigation item', 500);
        }
        return ServiceResponse::success('Navigation item deleted successfully', [], 200);
    }
}

