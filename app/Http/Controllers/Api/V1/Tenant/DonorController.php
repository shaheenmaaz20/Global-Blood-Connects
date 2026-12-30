<?php

namespace App\Http\Controllers\Api\V1\Tenant;

use App\Http\Controllers\Controller;
use App\Modules\Donors\Models\Donor;
use App\Modules\Donors\Models\DonorReportedHistory;
use App\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class DonorController extends Controller
{
    public function store(Request $request, TenantContext $tenant): JsonResponse
    {
        $data = $request->validate([
            'central_donor_uuid' => ['required', 'uuid'],
            'local_donor_number' => ['required', 'string', 'max:40'],
            'preferred_locale'   => ['sometimes', 'in:en,ur'],
        ]);

        $donor = Donor::query()->create([
            'uuid'               => (string) Str::uuid(),
            'central_donor_uuid' => $data['central_donor_uuid'],
            'local_donor_number' => $data['local_donor_number'],
            'status'             => 'active',
            'preferred_locale'   => $data['preferred_locale'] ?? 'en',
        ]);

        return response()->json(['data' => [
            'uuid'               => $donor->uuid,
            'central_donor_uuid' => $donor->central_donor_uuid,
            'local_donor_number' => $donor->local_donor_number,
            'status'             => $donor->status,
        ]], 201);
    }

    public function show(Request $request, string $uuid): JsonResponse
    {
        $donor = Donor::query()
            ->where('uuid', $uuid)
            ->with(['contacts', 'bloodGroupResults'])
            ->firstOrFail();

        return response()->json(['data' => $donor]);
    }

    public function storeReportedHistory(Request $request, string $donorUuid): JsonResponse
    {
        $donor = Donor::query()->where('uuid', $donorUuid)->firstOrFail();

        $data = $request->validate([
            'reported_date'       => ['required', 'date', 'before_or_equal:today'],
            'donation_type'       => ['nullable', 'in:whole_blood,platelets,plasma,double_red_cells'],
            'facility_name'       => ['nullable', 'string', 'max:180'],
            'facility_city'       => ['nullable', 'string', 'max:100'],
            'declaration_accepted' => ['required', 'accepted'],
        ]);

        $history = DonorReportedHistory::query()->create([
            'donor_id'            => $donor->id,
            'reported_date'       => $data['reported_date'],
            'donation_type'       => $data['donation_type'] ?? null,
            'facility_name'       => $data['facility_name'] ?? null,
            'facility_city'       => $data['facility_city'] ?? null,
            'verification_status' => 'pending',
            'declaration_accepted' => true,
        ]);

        return response()->json(['data' => [
            'id'                  => $history->id,
            'reported_date'       => $history->reported_date,
            'verification_status' => 'pending',
            'message'             => 'History submitted. Verification by institution staff is required.',
        ]], 201);
    }
}
