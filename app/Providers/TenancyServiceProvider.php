<?php

namespace App\Providers;

use App\Tenancy\LocalDevSecretResolver;
use App\Tenancy\TenantConnectionManager;
use App\Tenancy\TenantContext;
use App\Tenancy\TenantSecretResolver;
use Illuminate\Support\ServiceProvider;

final class TenancyServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(TenantContext::class, fn () => new TenantContext());

        $this->app->bind(TenantSecretResolver::class, function () {
            // Swap LocalDevSecretResolver with a cloud provider adapter in production.
            return new LocalDevSecretResolver();
        });

        $this->app->bind(TenantConnectionManager::class, function ($app) {
            return new TenantConnectionManager($app->make(TenantSecretResolver::class));
        });
    }
}
