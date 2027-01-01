<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super admin bypasses every gate across the application
        Gate::before(function ($user, string $ability) {
            return method_exists($user, 'hasRole') && $user->hasRole('super_admin') ? true : null;
        });

        // Ensure Livewire asset URL resolves properly under subdirectory installs (e.g. /hp/public)
        if (! $this->app->runningInConsole() && request()->getBaseUrl() !== '') {
            config(['livewire.asset_url' => rtrim(request()->getBaseUrl(), '/') . '/livewire/livewire.js']);
        }
    }
}
