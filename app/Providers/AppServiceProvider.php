<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Artisan;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (config('app.env') === 'production') {
            try {
                if (!Schema::hasTable('wisatas')) {
                    Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
                }
            } catch (\Exception $e) {
                // Abaikan jika sedang proses build
            }
        }
    }
}
