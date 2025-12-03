<?php

namespace App\Providers;

use App\Models\Ouser; // Use Ouser model for authentication
use Illuminate\Auth\Access\Gate;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(\App\Models\User::class, Ouser::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (function_exists('setExcelDefaultWriter')) {
            setExcelDefaultWriter();
        }
        //
        //   Gate::define('viewApiDocs', function (Ouser $user) {
        //     return $user->isAdmin();
        // });
    }
}
