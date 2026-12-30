<?php

namespace App\Http\Controllers\Api\V1\Tenant;

use App\Http\Controllers\Controller;
use App\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;

final class TenantHealthController extends Controller
{
    public function __invoke(TenantContext $tenant): JsonResponse
    {
        $institution = $tenant->get();

        return response()->json([
            'data' => [
                'institution_uuid' => $institution->uuid,
                'institution_name' => $institution->name,
                'status'           => 'connected',
            ],
        ]);
    }
}
