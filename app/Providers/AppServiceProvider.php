<?php

namespace App\Providers;

use App\Contracts\ProductCatalog;
use App\Services\InMemoryProductCatalog;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            ProductCatalog::class,
            InMemoryProductCatalog::class
        );
    }

    public function boot(): void
    {
        //
    }
}
