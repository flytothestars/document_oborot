<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Repositories\Interfaces\DocumentInterface;
use App\Repositories\Interfaces\DocumentFilesInterface;
use App\Repositories\Database\DocumentRepository;
use App\Repositories\Database\DocumentFilesRepository;
use App\Repositories\Database\DocumentSignerRepository;
use App\Repositories\Interfaces\DocumentSignerInterface;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(DocumentInterface::class, DocumentRepository::class);
        $this->app->bind(DocumentFilesInterface::class, DocumentFilesRepository::class);
        $this->app->bind(DocumentSignerInterface::class, DocumentSignerRepository::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
