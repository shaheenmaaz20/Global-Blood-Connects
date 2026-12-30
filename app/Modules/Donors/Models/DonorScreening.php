<?php

namespace App\Modules\Donors\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class DonorScreening extends TenantModel
{
    protected $table = 'donor_screenings';

    protected $casts = ['screening_date' => 'date'];

    public function donor(): BelongsTo { return $this->belongsTo(Donor::class); }

    public function answers(): HasMany { return $this->hasMany(ScreeningAnswer::class, 'screening_id'); }

    public function eligibilityAssessment(): HasOne
    {
        return $this->hasOne(EligibilityAssessment::class, 'screening_id');
    }
}
