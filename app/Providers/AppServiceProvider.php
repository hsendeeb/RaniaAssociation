<?php

namespace App\Providers;

use App\Filament\Auth\LogoutResponse;
use Filament\Auth\Http\Responses\Contracts\LogoutResponse as LogoutResponseContract;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Filament defaults to the panel login page after logout. Send all
        // users (teachers and admins included) to the public home page instead.
        $this->app->bind(LogoutResponseContract::class, LogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Inertia serialises ApiResources through their `Responsable` contract,
        // which would otherwise nest every prop under a `data` key. Disabling
        // the wrapper keeps single resources and plain collections flat, while
        // paginated collections still expose `data`, `links`, and `meta`.
        JsonResource::withoutWrapping();
    }
}
