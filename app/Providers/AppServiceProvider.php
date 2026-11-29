<?php

namespace App\Providers;

use App\View\Composers\AdminLayoutComposer;
use App\View\Composers\PublicLayoutComposer;
use Illuminate\Support\Facades\View;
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
        // Kirim Data Ke Layout Public
        View::composer([
            'components.layouts.public-navbar',
            'components.layouts.public-footer',
        ], PublicLayoutComposer::class);

        // Kirim Data Ke Layout Admin
        View::composer([
            'components.layouts.admin-sidebar',
            'components.layouts.admin-header',
            'components.layouts.admin-footer',
        ], AdminLayoutComposer::class);
    }
}
