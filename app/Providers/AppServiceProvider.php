<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\Sewa; // Import model Sewa
use App\Observers\SewaObserver; // Import SewaObserver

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
        // Pastikan baris ini hanya ada SATU kali
        Sewa::observe(SewaObserver::class);
    }
}
