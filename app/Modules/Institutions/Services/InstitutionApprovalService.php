<?php

namespace App\Modules\Institutions\Services;

use App\Central\Models\Institution;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

final class InstitutionApprovalService
{
    public function approve(Institution $institution, int $adminId): void
    {
        DB::connection('central')->transaction(function () use ($institution, $adminId) {
            $locked = Institution::query()
                ->whereKey($institution->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'institution' => 'Only pending institutions can be approved.',
                ]);
            }

            $locked->update([
                'status'      => 'approved',
                'approved_at' => now(),
                'approved_by' => $adminId,
            ]);
        });
    }

    public function activateAfterProvisioning(Institution $institution): void
    {
        $institution->update(['status' => 'active']);

        $conn = $institution->databaseConnection;
        if ($conn) {
            $conn->update(['provisioning_status' => 'ready']);
        }
    }
}
