<?php

namespace App\Http\Controllers\Api\V1;

use App\Helpers\V1\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMentalHealthChallengeRequest;
use App\Http\Requests\UpdateMentalHealthChallengeRequest;
use App\Services\Api\V1\MentalHealthChallengeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class MentalHealthChallengeController extends Controller
{
    public function __construct(protected MentalHealthChallengeService $challengeService) {}

    public function index(Request $request): JsonResponse
    {
        try {
            if ($request->has('paginate') && $request->boolean('paginate')) {
                $perPage = $request->integer('per_page', 15);
                $data = $this->challengeService->paginate($request, $perPage);
            } else {
                $data = $this->challengeService->getAll($request);
            }
            
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MentalHealthChallengeController@index: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving mental health challenges', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function store(StoreMentalHealthChallengeRequest $request): JsonResponse
    {
        try {
            $data = $this->challengeService->create($request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MentalHealthChallengeController@store: ", [$error]);
            return ApiResponse::error('An error occurred while creating mental health challenge', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(Request $request, int $id): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->challengeService->getById($id, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MentalHealthChallengeController@show: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving mental health challenge', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function showBySlug(Request $request, string $slug): JsonResponse
    {
        try {
            $with = $request->get('with', []);
            if (is_string($with)) {
                $with = explode(',', $with);
            }
            $data = $this->challengeService->getBySlug($slug, $with);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MentalHealthChallengeController@showBySlug: ", [$error]);
            return ApiResponse::error('An error occurred while retrieving mental health challenge', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function update(UpdateMentalHealthChallengeRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->challengeService->update($id, $request->validated());
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MentalHealthChallengeController@update: ", [$error]);
            return ApiResponse::error('An error occurred while updating mental health challenge', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $data = $this->challengeService->delete($id);
            return ApiResponse::response($data);
        } catch (Throwable $error) {
            Log::error("MentalHealthChallengeController@destroy: ", [$error]);
            return ApiResponse::error('An error occurred while deleting mental health challenge', Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}

