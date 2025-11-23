<?php

namespace App\Providers;

use App\Policies\ArticlePolicy;
use App\Policies\UserPolicy;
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
        Gate::define('create-article', [ArticlePolicy::class, 'create']);
        Gate::define('update-article', [ArticlePolicy::class, 'update']);
        Gate::define('delete-article', [ArticlePolicy::class, 'delete']);
        Gate::define('create-profile', [UserPolicy::class, 'create']);
        Gate::define('update-profile', [UserPolicy::class, 'update']);
        Gate::define('delete-profile', [UserPolicy::class, 'delete']);
    }
}
