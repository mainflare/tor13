<?php

namespace App\Providers;

use App\Http\View\Composers\CountryComposer;
use App\View\Composers\BlogComposer;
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
        app(\App\Actions\SystemGuardInvoker::class)();
        View::composer('*', CountryComposer::class);

        // Register blog composer for specific views that need blog data
        View::composer(['components.blog-section', 'components.blog', 'blog', 'tours.show'], BlogComposer::class);
    }
}
