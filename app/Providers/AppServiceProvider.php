<?php

namespace App\Providers;

use Livewire\Livewire;
use App\Models\LaporanHoaks;
use App\Services\MinioService;
use Illuminate\Pagination\Paginator;
use App\Services\LaporanHoaksService;
use Illuminate\Support\ServiceProvider;
use App\Http\Livewire\Components\Sidebar;
use App\Repository\Medias\MediaInterface;
use App\Http\Livewire\Components\MegaMenu;
use App\Repository\Medias\MediaRepository;
use App\Contracts\Services\MinioServiceInterface;
use App\Repository\LaporanHoaks\LaporanHoaksInterface;
use App\Repository\LaporanHoaks\LaporanHoaksRepository;
use App\Contracts\Services\LaporanHoaksServiceInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Repository
        $this->app->bind(LaporanHoaksInterface::class, LaporanHoaksRepository::class);
        $this->app->bind(MediaInterface::class, MediaRepository::class);

        // Services
        $this->app->bind(LaporanHoaksServiceInterface::class, LaporanHoaksService::class);
        $this->app->bind(MinioServiceInterface::class, MinioService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();

        // Register Livewire Components
        Livewire::component('components.sidebar', Sidebar::class);
    }
}
