<?php

namespace App\Tenancy;

/**
 * Local development secret resolver — reads from .env.
 * Replace with a cloud secret-manager adapter for production.
 */
final class LocalDevSecretResolver implements TenantSecretResolver
{
    public function resolve(string $secretReference): array
    {
        return [
            'host'     => env('TENANT_DB_HOST', '127.0.0.1'),
            'port'     => env('TENANT_DB_PORT', '3306'),
            'username' => env('LOCAL_TENANT_USERNAME', 'root'),
            'password' => env('LOCAL_TENANT_PASSWORD', ''),
        ];
    }
}
