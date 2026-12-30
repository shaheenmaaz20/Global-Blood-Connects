<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Central\Models\Institution;
use App\Http\Controllers\Controller;
use App\Modules\Institutions\Services\InstitutionApprovalService;
use App\Modules\Institutions\Services\InstitutionRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class InstitutionController extends Controller
{
    public function store(Request $request, InstitutionRegistrationService $service): JsonResponse
    {
        $data = $request->validate([
            'name'          => ['required', 'string', 'max:180'],
            'name_ur'       => ['nullable', 'string', 'max:180'],
            'type'          => ['required', 'in:hospital,blood_bank,laboratory'],
            'host'          => ['required', 'string', 'max:253'],
            'city'          => ['nullable', 'string', 'max:100'],
            'default_locale' => ['sometimes', 'in:en,ur'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['nullable', 'email', 'max:180'],
            'address'       => ['nullable', 'string'],
        ]);

        $institution = $service->register($data);

        return response()->json(['data' => [
            'uuid'   => $institution->uuid,
            'code'   => $institution->code,
            'name'   => $institution->name,
            'type'   => $institution->type,
            'status' => $institution->status,
        ]], 201);
    }

    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()?->is_platform_admin, 403);

        $institutions = Institution::query()
            ->with('domains')
            ->orderByDesc('created_at')
            ->paginate(25);

        return response()->json($institutions);
    }

    public function approve(
        Request $request,
        Institution $institution,
        InstitutionApprovalService $service
    ): JsonResponse {
        abort_unless($request->user()?->is_platform_admin, 403);

        $service->approve($institution, (int) $request->user()->getAuthIdentifier());

        return response()->json(['data' => ['uuid' => $institution->uuid, 'status' => 'approved']]);
    }

    public function activate(
        Request $request,
        Institution $institution,
        InstitutionApprovalService $service
    ): JsonResponse {
        abort_unless($request->user()?->is_platform_admin, 403);

        $service->activateAfterProvisioning($institution);

        return response()->json(['data' => ['uuid' => $institution->uuid, 'status' => 'active']]);
    }
}
