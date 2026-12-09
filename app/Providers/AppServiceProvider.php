<?php

namespace App\Providers;

use App\Models\Profile;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Level dan koin tersedia di semua view (header dan halaman anak).
        // Diambil sekali per request, dan hanya saat view benar-benar dirender.
        $profile = null;
        View::composer('*', function ($view) use (&$profile) {
            $profile ??= Profile::current();
            $view->with('profile', $profile);
        });
    }
}
