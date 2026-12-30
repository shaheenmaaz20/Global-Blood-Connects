<?php

namespace App\Modules\BloodInventory\Services;

use App\Modules\BloodInventory\Models\BloodUnit;
use App\Modules\BloodInventory\Models\BloodUnitStatusHistory;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class BloodUnitService
{
    public function create(array $data, int $actorId): BloodUnit
    {
        return DB::connection('tenant')->transaction(function () use ($data, $actorId) {
            $unit = BloodUnit::query()->create([
                'uuid'           => (string) Str::uuid(),
                'donation_id'    => $data['donation_id'],
                'unit_number'    => $data['unit_number'],
                'component_type' => $data['component_type'],
                'blood_group_id' => $data['blood_group_id'] ?? null,
                'collected_at'   => $data['collected_at'],
                'expires_at'     => $data['expires_at'] ?? null,
                'volume_ml'      => $data['volume_ml'] ?? null,
                'status'         => 'quarantined',
            ]);

            BloodUnitStatusHistory::query()->create([
                'blood_unit_id'   => $unit->id,
                'previous_status' => '',
                'new_status'      => 'quarantined',
                'reason'          => 'Unit created',
                'changed_by'      => $actorId,
            ]);

            return $unit;
        });
    }

    public function release(BloodUnit $unit, int $actorId, string $reason = 'All tests passed'): void
    {
        DB::connection('tenant')->transaction(function () use ($unit, $actorId, $reason) {
            $locked = BloodUnit::query()
                ->whereKey($unit->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'testing') {
                throw ValidationException::withMessages([
                    'unit' => "Cannot release unit with status: {$locked->status}",
                ]);
            }

            if ($locked->expires_at && $locked->expires_at->isPast()) {
                throw ValidationException::withMessages(['unit' => 'Unit has expired.']);
            }

            $locked->update(['status' => 'released']);

            BloodUnitStatusHistory::query()->create([
                'blood_unit_id'   => $locked->id,
                'previous_status' => 'testing',
                'new_status'      => 'released',
                'reason'          => $reason,
                'changed_by'      => $actorId,
            ]);
        });
    }
}
