<?php

namespace App\Tenancy;

use Illuminate\Support\Facades\DB;
use RuntimeException;

final class TenantConnectionManager
{
    public function __construct(
        private readonly TenantSecretResolver $secrets
    ) {}

    public function connect(string $secretReference, string $databaseIdentifier): void
    {
        $credentials = $this->secrets->resolve($secretReference);

        foreach (['host', 'port', 'username', 'password'] as $key) {
            if (!array_key_exists($key, $credentials)) {
                throw new RuntimeException("Tenant secret missing key: {$key}");
            }
        }

        // Database name always comes from central registry, never from request.
        config([
            'database.connections.tenant.host'     => $credentials['host'],
            'database.connections.tenant.port'     => $credentials['port'],
            'database.connections.tenant.database' => $databaseIdentifier,
            'database.connections.tenant.username' => $credentials['username'],
            'database.connections.tenant.password' => $credentials['password'],
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::connection('tenant')->getPdo(); // fail fast
    }

    public function disconnect(): void
    {
        DB::disconnect('tenant');
        DB::purge('tenant');
    }
}
