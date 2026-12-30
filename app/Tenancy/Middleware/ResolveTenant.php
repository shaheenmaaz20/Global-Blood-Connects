<?php

namespace App\Tenancy\Middleware;

use App\Central\Models\InstitutionDomain;
use App\Tenancy\TenantConnectionManager;
use App\Tenancy\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ResolveTenant
{
    public function __construct(
        private readonly TenantContext $context,
        private readonly TenantConnectionManager $connections,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        abort_unless($user, 401, 'Authentication required.');

        // Tenant resolved from verified host mapping — never from request body.
        $host = strtolower($request->getHost());

        $domain = InstitutionDomain::query()
            ->with('institution.databaseConnection')
            ->where('host', $host)
            ->where('is_verified', true)
            ->first();

        abort_unless($domain, 404, 'Institution endpoint not found.');

        $institution = $domain->institution;

        abort_unless($institution && $institution->status === 'active', 403, 'Institution is not active.');
        abort_unless($institution->databaseConnection, 503, 'Institution database not configured.');
        abort_unless(
            $institution->databaseConnection->provisioning_status === 'ready',
            503,
            'Institution database is not ready.'
        );

        $hasMembership = $user->is_platform_admin
            || $institution->memberships()
                ->where('user_id', $user->getAuthIdentifier())
                ->where('status', 'active')
                ->exists();

        abort_unless($hasMembership, 403, 'Institution access denied.');

        try {
            $this->connections->connect(
                $institution->databaseConnection->secret_reference,
                $institution->databaseConnection->database_identifier
            );
            $this->context->set($institution);
            $request->attributes->set('tenant_institution_uuid', $institution->uuid);

            return $next($request);
        } finally {
            $this->connections->disconnect();
            $this->context->clear();
        }
    }
}
