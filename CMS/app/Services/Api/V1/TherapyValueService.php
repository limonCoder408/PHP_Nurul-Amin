<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\TherapyValueRepositoryInterface;
use App\Http\Resources\TherapyValueResource;
use Illuminate\Http\Request;

class TherapyValueService
{
    public function __construct(protected TherapyValueRepositoryInterface $therapyValueRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['category', 'is_active', 'order_by', 'order_direction']);
        $values = $this->therapyValueRepository->getAll($filters);
        
        return ServiceResponse::success(
            'Therapy values retrieved successfully',
            ['therapy_values' => TherapyValueResource::collection(collect($values))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['category', 'is_active', 'order_by', 'order_direction']);
        $paginated = $this->therapyValueRepository->paginate($perPage, $filters);
        
        return ServiceResponse::success(
            'Therapy values retrieved successfully',
            [
                'therapy_values' => TherapyValueResource::collection($paginated->items()),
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
        $value = $this->therapyValueRepository->getById($id);
        
        if (!$value) {
            return ServiceResponse::error('Therapy value not found', 404);
        }

        if (!empty($with)) {
            $value->load($with);
        }

        return ServiceResponse::success(
            'Therapy value retrieved successfully',
            ['therapy_value' => new TherapyValueResource($value)],
            200
        );
    }

    public function getBySlug(string $slug, array $with = []): array
    {
        $value = $this->therapyValueRepository->getBySlug($slug);
        
        if (!$value) {
            return ServiceResponse::error('Therapy value not found', 404);
        }

        if (!empty($with)) {
            $value->load($with);
        }

        return ServiceResponse::success(
            'Therapy value retrieved successfully',
            ['therapy_value' => new TherapyValueResource($value)],
            200
        );
    }

    public function getByCategory(string $category): array
    {
        $values = $this->therapyValueRepository->getByCategory($category);
        
        return ServiceResponse::success(
            'Therapy values retrieved successfully',
            ['therapy_values' => TherapyValueResource::collection(collect($values))],
            200
        );
    }

    public function create(array $data): array
    {
        $value = $this->therapyValueRepository->create($data);
        
        return ServiceResponse::success(
            'Therapy value created successfully',
            ['therapy_value' => new TherapyValueResource($value)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $value = $this->therapyValueRepository->getById($id);
        
        if (!$value) {
            return ServiceResponse::error('Therapy value not found', 404);
        }

        $updated = $this->therapyValueRepository->update($id, $data);
        
        if (!$updated) {
            return ServiceResponse::error('Failed to update therapy value', 500);
        }

        $value->refresh();
        
        return ServiceResponse::success(
            'Therapy value updated successfully',
            ['therapy_value' => new TherapyValueResource($value)],
            200
        );
    }

    public function delete(int $id): array
    {
        $value = $this->therapyValueRepository->getById($id);
        
        if (!$value) {
            return ServiceResponse::error('Therapy value not found', 404);
        }

        $deleted = $this->therapyValueRepository->delete($id);
        
        if (!$deleted) {
            return ServiceResponse::error('Failed to delete therapy value', 500);
        }

        return ServiceResponse::success('Therapy value deleted successfully', [], 200);
    }
}

