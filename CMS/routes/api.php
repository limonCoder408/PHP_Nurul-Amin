<?php

use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ContentBlockController;
use App\Http\Controllers\Api\V1\MediaController;
use App\Http\Controllers\Api\V1\MentalHealthChallengeController;
use App\Http\Controllers\Api\V1\NavigationItemController;
use App\Http\Controllers\Api\V1\PageController;
use App\Http\Controllers\Api\V1\PageSectionController;
use App\Http\Controllers\Api\V1\SiteSettingController;
use App\Http\Controllers\Api\V1\TherapyValueController;


Route::prefix('v1')->group(function () {

    Route::post('/register', [UserController::class, 'register']);
    Route::post('/login', [UserController::class, 'login']);

    # Authenticated routes
    Route::middleware('auth:sanctum')->group(function () {
        # User routes
        Route::get('/users', [UserController::class, 'getAllUsers']);
        Route::post('/logout', [UserController::class, 'logout']);

        # Media routes
        Route::apiResource('media', MediaController::class);

        # Pages routes
        Route::apiResource('pages', PageController::class);
        Route::get('/pages/slug/{slug}', [PageController::class, 'showBySlug']);

        # Page Sections routes
        Route::apiResource('page-sections', PageSectionController::class);

        # Content Blocks routes
        Route::apiResource('content-blocks', ContentBlockController::class);

        # Mental Health Challenges routes
        Route::apiResource('mental-health-challenges', MentalHealthChallengeController::class);
        Route::get('/mental-health-challenges/slug/{slug}', [MentalHealthChallengeController::class, 'showBySlug']);

        # Therapy Values routes
        Route::apiResource('therapy-values', TherapyValueController::class);
        Route::get('/therapy-values/slug/{slug}', [TherapyValueController::class, 'showBySlug']);

        # Navigation Items routes
        Route::apiResource('navigation-items', NavigationItemController::class);

        # Site Settings routes
        Route::apiResource('site-settings', SiteSettingController::class);
        Route::get('/site-settings/key/{key}', [SiteSettingController::class, 'showByKey']);
    });
});

