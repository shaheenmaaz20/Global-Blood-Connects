<?php

namespace App\Modules\Donors\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class EligibilityAssessment extends TenantModel
{
    protected $table = 'eligibility_assessments';

    protected $casts = [
        'assessed_at' => 'immutable_datetime',
        'defer_until' => 'date',
    ];

    public function donor(): BelongsTo { return $this->belongsTo(Donor::class); }
}
