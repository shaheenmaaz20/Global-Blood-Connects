<?php

namespace App\Http\Controllers\Api\V1\Tenant;

use App\Http\Controllers\Controller;
use App\Modules\BloodRequests\Models\BloodRequest;
use App\Modules\BloodRequests\Models\BloodRequestItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

final class BloodRequestController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        // Hospital form sends flat fields; turn them into items
        if ($request->filled('blood_group')) {
            $bg = (string) $request->input('blood_group');
            $map = ['packed_rbc' => 'red_cells', 'cryo' => 'cryoprecipitate'];
            $comp = (string) $request->input('component', 'whole_blood');

            $request->merge([
                'clinical_indication' => $request->input('notes'),
                'items' => [[
                    'component_type' => $map[$comp] ?? $comp,
                    'abo_group'      => substr($bg, 0, -1),
                    'rh_type'        => str_ends_with($bg, '+') ? 'positive' : 'negative',
                    'quantity'       => $request->input('units_requested'),
                ]],
            ]);
        }

        $data = $request->validate([
            'patient_id'             => ['nullable', 'integer'],
            'priority'               => ['required', 'in:routine,urgent,emergency'],
            'clinical_indication'    => ['nullable', 'string', 'max:255'],
            'idempotency_key'        => ['nullable', 'string', 'max:64'],
            'items'                  => ['required', 'array', 'min:1', 'max:10'],
            'items.*.component_type' => ['required', 'in:whole_blood,red_cells,platelets,plasma,cryoprecipitate'],
            'items.*.abo_group'      => ['nullable', 'in:A,B,AB,O'],
            'items.*.rh_type'        => ['nullable', 'in:positive,negative'],
            'items.*.quantity'       => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        if (!empty($data['idempotency_key'])) {
            $existing = BloodRequest::query()
                ->where('idempotency_key', $data['idempotency_key'])
                ->first();
            if ($existing) {
                return response()->json(['data' => ['uuid' => $existing->uuid, 'idempotent' => true]]);
            }
        }

        $bloodRequest = DB::connection('tenant')->transaction(function () use ($data, $request) {
            $br = BloodRequest::query()->create([
                'uuid'                => (string) Str::uuid(),
                'request_number'      => 'REQ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6)),
                'patient_id'          => $data['patient_id'] ?? null,
                'priority'            => $data['priority'],
                'status'              => 'pending',
                'clinical_indication' => $data['clinical_indication'] ?? null,
                'requested_by'        => $request->user()->getAuthIdentifier(),
                'idempotency_key'     => $data['idempotency_key'] ?? null,
            ]);

            foreach ($data['items'] as $item) {
                BloodRequestItem::query()->create([
                    'blood_request_id'   => $br->id,
                    'component_type'     => $item['component_type'],
                    'abo_group'          => $item['abo_group'] ?? null,
                    'rh_type'            => $item['rh_type'] ?? null,
                    'quantity_requested' => $item['quantity'],
                    'status'             => 'pending',
                ]);
            }

            return $br;
        });

        return response()->json(['data' => [
            'uuid'           => $bloodRequest->uuid,
            'request_number' => $bloodRequest->request_number,
            'priority'       => $bloodRequest->priority,
            'status'         => $bloodRequest->status,
        ]], 201);
    }

    public function index(Request $request): JsonResponse
    {
        $requests = BloodRequest::query()
            ->with(['patient', 'items'])
            ->orderByDesc('created_at')
            ->paginate(25);

        return response()->json($requests);
    }

    public function show(string $uuid): JsonResponse
    {
        $request = BloodRequest::query()
            ->where('uuid', $uuid)
            ->with(['patient', 'items'])
            ->firstOrFail();

        return response()->json(['data' => $request]);
    }
}