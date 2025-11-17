<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\MediaRepositoryInterface;
use App\Http\Resources\MediaResource;
use Illuminate\Http\Request;

class MediaService
{
    public function __construct(protected MediaRepositoryInterface $mediaRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['type', 'collection', 'is_active', 'order_by', 'order_direction']);
        $media = $this->mediaRepository->getAll($filters);
        
        return ServiceResponse::success(
            'Media retrieved successfully',
            ['media' => MediaResource::collection(collect($media))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['type', 'collection', 'is_active', 'order_by', 'order_direction']);
        $paginated = $this->mediaRepository->paginate($perPage, $filters);
        
        return ServiceResponse::success(
            'Media retrieved successfully',
            [
                'media' => MediaResource::collection($paginated->items()),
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

    public function getById(int $id): array
    {
        $media = $this->mediaRepository->getById($id);
        
        if (!$media) {
            return ServiceResponse::error('Media not found', 404);
        }

        return ServiceResponse::success(
            'Media retrieved successfully',
            ['media' => new MediaResource($media)],
            200
        );
    }

    public function create(array $data): array
    {
        $media = $this->mediaRepository->create($data);
        
        return ServiceResponse::success(
            'Media created successfully',
            ['media' => new MediaResource($media)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $media = $this->mediaRepository->getById($id);
        
        if (!$media) {
            return ServiceResponse::error('Media not found', 404);
        }

        $updated = $this->mediaRepository->update($id, $data);
        
        if (!$updated) {
            return ServiceResponse::error('Failed to update media', 500);
        }

        $media->refresh();
        
        return ServiceResponse::success(
            'Media updated successfully',
            ['media' => new MediaResource($media)],
            200
        );
    }

    public function delete(int $id): array
    {
        $media = $this->mediaRepository->getById($id);
        
        if (!$media) {
            return ServiceResponse::error('Media not found', 404);
        }

        $deleted = $this->mediaRepository->delete($id);
        
        if (!$deleted) {
            return ServiceResponse::error('Failed to delete media', 500);
        }

        return ServiceResponse::success('Media deleted successfully', [], 200);
    }
}

