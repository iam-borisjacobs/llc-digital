<?php

namespace App\Providers;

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
        // Dynamically register the disk to avoid 500 errors on production if config is cached
        if (!config('filesystems.disks.public_uploads')) {
            config(['filesystems.disks.public_uploads' => [
                'driver' => 'local',
                'root' => public_path('uploads'),
                'url' => rtrim(config('app.url', 'http://localhost'), '/').'/uploads',
                'visibility' => 'public',
                'throw' => false,
            ]]);
        }
    }
}
