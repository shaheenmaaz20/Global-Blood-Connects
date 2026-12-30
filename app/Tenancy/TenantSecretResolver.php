<?php

namespace App\Tenancy;

interface TenantSecretResolver
{
    /**
     * Resolve DB credentials from a secret store.
     * Returns array with keys: host, port, username, password.
     * Database name is supplied separately from the central registry.
     */
    public function resolve(string $secretReference): array;
}
