<?php

namespace App\Modules\Institutions\Services;

use App\Central\Models\Institution;
use App\Central\Models\InstitutionDomain;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class InstitutionRegistrationService
{
    public function register(array $data): Institution
    {
        $host = strtolower(rtrim($data['host'], '.'));

        if (!preg_match('/^(?=.{1,253}$)([a-z0-9](?:[a-z0-9\-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $host)) {
            throw ValidationException::withMessages(['host' => 'Enter a valid fully qualified domain name.']);
        }

        return DB::connection('central')->transaction(function () use ($data, $host) {
            $institution = Institution::query()->create([
                'uuid'         => (string) Str::uuid(),
                'code'         => strtoupper(Str::random(10)),
                'name'         => $data['name'],
                'name_ur'      => $data['name_ur'] ?? null,
                'type'         => $data['type'],
                'status'       => 'pending',
                'city'         => $data['city'] ?? null,
                'country_code' => 'PK',
                'timezone'     => 'Asia/Karachi',
                'default_locale' => $data['default_locale'] ?? 'en',
                'contact_phone'  => $data['contact_phone'] ?? null,
                'contact_email'  => $data['contact_email'] ?? null,
                'address'        => $data['address'] ?? null,
            ]);

            InstitutionDomain::query()->create([
                'institution_id' => $institution->id,
                'host'           => $host,
                'is_verified'    => false,
            ]);

            return $institution;
        });
    }
}
