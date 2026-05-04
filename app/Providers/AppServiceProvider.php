<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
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
        $this->app->booted(function () {
            if ($this->app->runningInConsole()) {
                return;
            }

            // XAMPP / subdirectory: align generated URLs with the browser request so login/register
            // POST targets and CSRF/session stay on the same host/path as the page.
            $root = request()->root();
            if (is_string($root) && $root !== '') {
                URL::forceRootUrl(rtrim($root, '/'));
            }
        });
    }
}
