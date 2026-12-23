<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        Paginator::useBootstrapFive();

        // Hubungkan seluruh @can() / Gate::allows() di aplikasi ke data
        // Role -> Permission yang diatur lewat menu User Management, supaya
        // nama permission apa pun (mis. 'pekerjaan-harian.delete') otomatis
        // dicek lewat User::hasPermission() tanpa perlu Gate::define satu-satu.
        //
        // Super Admin dikecualikan dari RBAC: selalu lolos semua @can()
        // tanpa perlu permission-nya dicentang satu per satu di Master Role.
        Gate::before(function ($user, string $ability) {
            if ($user->role?->name === 'Super Admin') {
                return true;
            }

            return $user->hasPermission($ability) ?: null;
        });
    }
}
