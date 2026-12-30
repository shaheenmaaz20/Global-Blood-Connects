<?php

namespace App\Http\Controllers\Api\V1\Tenant;

use App\Http\Controllers\Controller;
use App\Modules\BloodInventory\Models\BloodUnit;
use App\Modules\BloodInventory\Services\BloodUnitService;
use App\Modules\BloodInventory\Services\InventoryReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

final class BloodInventoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = BloodUnit::query()
            ->where('status', 'released')
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->with('bloodGroup:id,abo_group,rh_type,label');

        if ($request->filled('component_type')) {
            $query->where('component_type', $request->component_type);
        }
        if ($request->filled('blood_group_id')) {
            $query->where('blood_group_id', $request->blood_group_id);
        }

        $units = $query->paginate(50);

        return response()->json($units);
    }

    public function store(Request $request, BloodUnitService $service): JsonResponse
    {
        $data = $request->validate([
            'donation_id'    => ['required', 'integer', 'exists:tenant.donations,id'],
            'unit_number'    => ['required', 'string', 'max:64', 'unique:tenant.blood_units,unit_number'],
            'component_type' => ['required', 'in:whole_blood,red_cells,platelets,plasma,cryoprecipitate'],
            'blood_group_id' => ['nullable', 'integer', 'exists:tenant.blood_groups,id'],
            'collected_at'   => ['required', 'date'],
            'expires_at'     => ['nullable', 'date', 'after:collected_at'],
            'volume_ml'      => ['nullable', 'numeric', 'min:0'],
        ]);

        $unit = $service->create($data, (int) $request->user()->getAuthIdentifier());

        return response()->json(['data' => [
            'uuid'           => $unit->uuid,
            'unit_number'    => $unit->unit_number,
            'component_type' => $unit->component_type,
            'status'         => $unit->status,
            'expires_at'     => $unit->expires_at,
        ]], 201);
    }

    public function reserve(
        Request $request,
        string $uuid,
        InventoryReservationService $service
    ): JsonResponse {
        $data = $request->validate([
            'blood_request_uuid' => ['required', 'uuid'],
        ]);

        $reservationUuid = $service->reserve(
            $uuid,
            $data['blood_request_uuid'],
            (int) $request->user()->getAuthIdentifier()
        );

        return response()->json(['data' => ['reservation_uuid' => $reservationUuid]], 201);
    }
}
