<?php

namespace App\Modules\Donors\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DonorReportedHistory extends TenantModel
{
    protected $table = 'donor_reported_history';

    protected $casts = [
        'reported_date'    => 'date',
        'verified_at'      => 'immutable_datetime',
        'declaration_accepted' => 'boolean',
    ];

    public function donor(): BelongsTo { return $this->belongsTo(Donor::class); }
}
