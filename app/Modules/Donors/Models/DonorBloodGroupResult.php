<?php

namespace App\Modules\Donors\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DonorBloodGroupResult extends TenantModel
{
    protected $table = 'donor_blood_group_results';

    protected $casts = ['verified_at' => 'immutable_datetime', 'is_current' => 'boolean'];

    public function donor(): BelongsTo { return $this->belongsTo(Donor::class); }
}
