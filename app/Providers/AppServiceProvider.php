<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\GenerateRepositoryInterface;
use App\Repositories\Database\GenerateDatabaseRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(GenerateRepositoryInterface::class, GenerateDatabaseRepository::class); 
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
