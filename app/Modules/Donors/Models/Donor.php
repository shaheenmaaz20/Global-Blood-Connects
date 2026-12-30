<?php

namespace App\Modules\Donors\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Donor extends TenantModel
{
    use SoftDeletes;

    protected $table = 'donors';

    protected $fillable = [
        'uuid', 'central_donor_uuid', 'local_donor_number',
        'status', 'preferred_locale',
    ];

    public function contacts(): HasOne
    {
        return $this->hasOne(DonorContact::class);
    }

    public function bloodGroupResults(): HasMany
    {
        return $this->hasMany(DonorBloodGroupResult::class);
    }

    public function reportedHistory(): HasMany
    {
        return $this->hasMany(DonorReportedHistory::class);
    }

    public function screenings(): HasMany
    {
        return $this->hasMany(\App\Modules\Donors\Models\DonorScreening::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(\App\Modules\Donations\Models\Donation::class);
    }
}
