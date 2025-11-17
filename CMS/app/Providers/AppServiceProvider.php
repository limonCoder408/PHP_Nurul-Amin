<?php

namespace App\Providers;

use App\Interfaces\Api\V1\Repository\ContentBlockRepositoryInterface;
use App\Interfaces\Api\V1\Repository\MediaRepositoryInterface;
use App\Interfaces\Api\V1\Repository\MentalHealthChallengeRepositoryInterface;
use App\Interfaces\Api\V1\Repository\NavigationItemRepositoryInterface;
use App\Interfaces\Api\V1\Repository\PageRepositoryInterface;
use App\Interfaces\Api\V1\Repository\PageSectionRepositoryInterface;
use App\Interfaces\Api\V1\Repository\SiteSettingRepositoryInterface;
use App\Interfaces\Api\V1\Repository\TherapyValueRepositoryInterface;
use App\Interfaces\Api\V1\Repository\UserRepositoryInterface;
use App\Repositories\Api\V1\ContentBlockRepository;
use App\Repositories\Api\V1\MediaRepository;
use App\Repositories\Api\V1\MentalHealthChallengeRepository;
use App\Repositories\Api\V1\NavigationItemRepository;
use App\Repositories\Api\V1\PageRepository;
use App\Repositories\Api\V1\PageSectionRepository;
use App\Repositories\Api\V1\SiteSettingRepository;
use App\Repositories\Api\V1\TherapyValueRepository;
use App\Repositories\Api\V1\UserRepository;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(UserRepositoryInterface::class, UserRepository::class);
        $this->app->bind(MediaRepositoryInterface::class, MediaRepository::class);
        $this->app->bind(PageRepositoryInterface::class, PageRepository::class);
        $this->app->bind(PageSectionRepositoryInterface::class, PageSectionRepository::class);
        $this->app->bind(ContentBlockRepositoryInterface::class, ContentBlockRepository::class);
        $this->app->bind(MentalHealthChallengeRepositoryInterface::class, MentalHealthChallengeRepository::class);
        $this->app->bind(TherapyValueRepositoryInterface::class, TherapyValueRepository::class);
        $this->app->bind(NavigationItemRepositoryInterface::class, NavigationItemRepository::class);
        $this->app->bind(SiteSettingRepositoryInterface::class, SiteSettingRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
