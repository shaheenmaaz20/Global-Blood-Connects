<?php

namespace App\Modules\BloodInventory\Services;

use App\Modules\BloodInventory\Models\BloodUnit;
use App\Modules\BloodInventory\Models\BloodUnitStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class InventoryReservationService
{
    public function reserve(string $bloodUnitUuid, string $requestUuid, int $actorId): string
    {
        return DB::connection('tenant')->transaction(function () use ($bloodUnitUuid, $requestUuid, $actorId) {
            $unit = BloodUnit::query()
                ->where('uuid', $bloodUnitUuid)
                ->lockForUpdate()
                ->first();

            abort_unless($unit, 404, 'Blood unit not found.');

            if ($unit->status !== 'released') {
                throw ValidationException::withMessages(['unit' => 'Unit is not available for reservation.']);
            }

            if ($unit->expires_at && $unit->expires_at->isPast()) {
                throw ValidationException::withMessages(['unit' => 'Unit has expired.']);
            }

            $reservationUuid = (string) Str::uuid();

            DB::connection('tenant')->table('inventory_reservations')->insert([
                'uuid'              => $reservationUuid,
                'blood_unit_id'     => $unit->id,
                'blood_request_uuid' => $requestUuid,
                'status'            => 'reserved',
                'reserved_by'       => $actorId,
                'reserved_at'       => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            $unit->update(['status' => 'reserved']);

            DB::connection('tenant')->table('inventory_transactions')->insert([
                'uuid'              => (string) Str::uuid(),
                'blood_unit_id'     => $unit->id,
                'transaction_type'  => 'reserved',
                'reference_uuid'    => $reservationUuid,
                'performed_by'      => $actorId,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            BloodUnitStatusHistory::query()->create([
                'blood_unit_id'   => $unit->id,
                'previous_status' => 'released',
                'new_status'      => 'reserved',
                'reason'          => "Reserved for request {$requestUuid}",
                'changed_by'      => $actorId,
            ]);

            return $reservationUuid;
        });
    }

    public function issue(string $bloodUnitUuid, int $patientId, int $requestId, int $actorId, string $idempotencyKey): string
    {
        return DB::connection('tenant')->transaction(function () use (
            $bloodUnitUuid, $patientId, $requestId, $actorId, $idempotencyKey
        ) {
            $existing = DB::connection('tenant')->table('blood_issue_records')
                ->where('idempotency_key', $idempotencyKey)
                ->first();

            if ($existing) {
                return $existing->uuid;
            }

            $unit = BloodUnit::query()
                ->where('uuid', $bloodUnitUuid)
                ->lockForUpdate()
                ->firstOrFail();

            if (!in_array($unit->status, ['reserved', 'released'])) {
                throw ValidationException::withMessages(['unit' => 'Unit is not issuable.']);
            }

            $issueUuid = (string) Str::uuid();

            DB::connection('tenant')->table('blood_issue_records')->insert([
                'uuid'              => $issueUuid,
                'blood_unit_id'     => $unit->id,
                'patient_id'        => $patientId,
                'blood_request_id'  => $requestId,
                'idempotency_key'   => $idempotencyKey,
                'issued_by'         => $actorId,
                'issued_at'         => now(),
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            $unit->update(['status' => 'issued']);

            BloodUnitStatusHistory::query()->create([
                'blood_unit_id'   => $unit->id,
                'previous_status' => $unit->status,
                'new_status'      => 'issued',
                'reason'          => "Issued to patient {$patientId}",
                'changed_by'      => $actorId,
            ]);

            return $issueUuid;
        });
    }
}
