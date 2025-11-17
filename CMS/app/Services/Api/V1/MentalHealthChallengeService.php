<?php

namespace App\Services\Api\V1;

use App\Helpers\V1\ServiceResponse;
use App\Interfaces\Api\V1\Repository\MentalHealthChallengeRepositoryInterface;
use App\Http\Resources\MentalHealthChallengeResource;
use Illuminate\Http\Request;

class MentalHealthChallengeService
{
    public function __construct(protected MentalHealthChallengeRepositoryInterface $challengeRepository) {}

    public function getAll(Request $request): array
    {
        $filters = $request->only(['is_active', 'order_by', 'order_direction']);
        $challenges = $this->challengeRepository->getAll($filters);
        
        return ServiceResponse::success(
            'Mental health challenges retrieved successfully',
            ['mental_health_challenges' => MentalHealthChallengeResource::collection(collect($challenges))],
            200
        );
    }

    public function paginate(Request $request, int $perPage = 15): array
    {
        $filters = $request->only(['is_active', 'order_by', 'order_direction']);
        $paginated = $this->challengeRepository->paginate($perPage, $filters);
        
        return ServiceResponse::success(
            'Mental health challenges retrieved successfully',
            [
                'mental_health_challenges' => MentalHealthChallengeResource::collection($paginated->items()),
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
        $challenge = $this->challengeRepository->getById($id);
        
        if (!$challenge) {
            return ServiceResponse::error('Mental health challenge not found', 404);
        }

        if (!empty($with)) {
            $challenge->load($with);
        }

        return ServiceResponse::success(
            'Mental health challenge retrieved successfully',
            ['mental_health_challenge' => new MentalHealthChallengeResource($challenge)],
            200
        );
    }

    public function getBySlug(string $slug, array $with = []): array
    {
        $challenge = $this->challengeRepository->getBySlug($slug);
        
        if (!$challenge) {
            return ServiceResponse::error('Mental health challenge not found', 404);
        }

        if (!empty($with)) {
            $challenge->load($with);
        }

        return ServiceResponse::success(
            'Mental health challenge retrieved successfully',
            ['mental_health_challenge' => new MentalHealthChallengeResource($challenge)],
            200
        );
    }

    public function create(array $data): array
    {
        $challenge = $this->challengeRepository->create($data);
        
        return ServiceResponse::success(
            'Mental health challenge created successfully',
            ['mental_health_challenge' => new MentalHealthChallengeResource($challenge)],
            201
        );
    }

    public function update(int $id, array $data): array
    {
        $challenge = $this->challengeRepository->getById($id);
        
        if (!$challenge) {
            return ServiceResponse::error('Mental health challenge not found', 404);
        }

        $updated = $this->challengeRepository->update($id, $data);
        
        if (!$updated) {
            return ServiceResponse::error('Failed to update mental health challenge', 500);
        }

        $challenge->refresh();
        
        return ServiceResponse::success(
            'Mental health challenge updated successfully',
            ['mental_health_challenge' => new MentalHealthChallengeResource($challenge)],
            200
        );
    }

    public function delete(int $id): array
    {
        $challenge = $this->challengeRepository->getById($id);
        
        if (!$challenge) {
            return ServiceResponse::error('Mental health challenge not found', 404);
        }

        $deleted = $this->challengeRepository->delete($id);
        
        if (!$deleted) {
            return ServiceResponse::error('Failed to delete mental health challenge', 500);
        }

        return ServiceResponse::success('Mental health challenge deleted successfully', [], 200);
    }
}

