<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\DocumentInterface;
use App\Repositories\Interfaces\DocumentFilesInterface;
use App\Repositories\Database\DocumentRepository;
use App\Repositories\Database\DocumentFilesRepository;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DocumentInterface::class, DocumentRepository::class);
        $this->app->bind(DocumentFilesInterface::class, DocumentFilesRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
