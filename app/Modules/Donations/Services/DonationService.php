<?php

namespace App\Modules\Donations\Services;

use App\Modules\Donations\Models\Donation;
use App\Modules\Donors\Models\Donor;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class DonationService
{
    public function register(array $data, int $actorId): Donation
    {
        return DB::connection('tenant')->transaction(function () use ($data, $actorId) {
            $donor = Donor::on('tenant')
                ->where('uuid', $data['local_donor_uuid'])
                ->lockForUpdate()
                ->first();

            if (!$donor) {
                throw ValidationException::withMessages([
                    'local_donor_uuid' => 'Donor not found at this institution.',
                ]);
            }

            if ($donor->status !== 'active') {
                throw ValidationException::withMessages([
                    'local_donor_uuid' => 'Donor is not active.',
                ]);
            }

            $uuid = (string) Str::uuid();

            $donation = Donation::query()->create([
                'uuid'              => $uuid,
                'donor_id'          => $donor->id,
                'central_donor_uuid' => $donor->central_donor_uuid,
                'donation_number'   => 'DON-' . now()->format('Ymd') . '-' . strtoupper(Str::random(8)),
                'donation_type'     => $data['donation_type'],
                'donation_date'     => $data['donation_date'],
                'status'            => 'registered',
                'created_by'        => $actorId,
                'notes'             => $data['notes'] ?? null,
            ]);

            DB::connection('tenant')->table('outbox_events')->insert([
                'event_uuid'    => (string) Str::uuid(),
                'event_type'    => 'donation.registered',
                'aggregate_uuid' => $uuid,
                'payload'       => json_encode([
                    'donation_uuid'      => $uuid,
                    'central_donor_uuid' => $donor->central_donor_uuid,
                ], JSON_THROW_ON_ERROR),
                'created_at'    => now(),
                'updated_at'    => now(),
            ]);

            return $donation;
        });
    }
}
