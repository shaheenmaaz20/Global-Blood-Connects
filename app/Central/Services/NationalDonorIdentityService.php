<?php

namespace App\Central\Services;

use App\Central\Models\Donor;
use App\Central\Models\DonorIdentifier;
use App\Central\Models\DonorInstitutionLink;
use App\Central\Models\Institution;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class NationalDonorIdentityService
{
    public function createOrFind(array $data, Institution $institution): array
    {
        // Check for duplicate by CNIC HMAC before creating
        if (!empty($data['cnic_hmac'])) {
            $existing = DonorIdentifier::query()
                ->where('identifier_type', 'cnic_hmac')
                ->where('identifier_hash', $data['cnic_hmac'])
                ->first();

            if ($existing) {
                return ['donor' => $existing->donor, 'created' => false];
            }
        }

        $donor = DB::connection('central')->transaction(function () use ($data) {
            $d = Donor::query()->create([
                'uuid'            => (string) Str::uuid(),
                'donor_number'    => $this->generateDonorNumber(),
                'full_name'       => $data['full_name'],
                'full_name_ur'    => $data['full_name_ur'] ?? null,
                'phone_encrypted' => isset($data['phone']) ? encrypt($data['phone']) : null,
                'email_encrypted' => isset($data['email']) ? encrypt($data['email']) : null,
                'cnic_hash'       => $data['cnic_hmac'] ?? null,
                'gender'          => $data['gender'] ?? null,
                'preferred_locale' => $data['preferred_locale'] ?? 'en',
                'status'          => 'pending_verification',
            ]);

            if (!empty($data['cnic_hmac'])) {
                DonorIdentifier::query()->create([
                    'donor_id'        => $d->id,
                    'identifier_type' => 'cnic_hmac',
                    'identifier_hash' => $data['cnic_hmac'],
                ]);
            }

            return $d;
        });

        return ['donor' => $donor, 'created' => true];
    }

    public function linkToInstitution(Donor $donor, Institution $institution, string $localDonorUuid): DonorInstitutionLink
    {
        return DB::connection('central')->transaction(function () use ($donor, $institution, $localDonorUuid) {
            $existing = DonorInstitutionLink::query()
                ->where('donor_id', $donor->id)
                ->where('institution_id', $institution->id)
                ->first();

            if ($existing) {
                if ($existing->status !== 'active') {
                    $existing->update(['status' => 'active', 'revoked_at' => null]);
                }
                return $existing;
            }

            return DonorInstitutionLink::query()->create([
                'donor_id'        => $donor->id,
                'institution_id'  => $institution->id,
                'local_donor_uuid' => $localDonorUuid,
                'status'          => 'active',
                'linked_at'       => now(),
            ]);
        });
    }

    private function generateDonorNumber(): string
    {
        do {
            $number = 'NDB-' . now()->format('Y') . '-' . strtoupper(Str::random(8));
        } while (Donor::query()->where('donor_number', $number)->exists());

        return $number;
    }
}
