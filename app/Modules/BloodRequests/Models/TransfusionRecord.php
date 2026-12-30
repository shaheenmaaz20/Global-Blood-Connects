<?php

namespace App\Modules\BloodRequests\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class TransfusionRecord extends TenantModel
{
    protected $table = 'transfusion_records';

    protected $casts = [
        'started_at'   => 'immutable_datetime',
        'completed_at' => 'immutable_datetime',
    ];

    public function reactions(): HasMany { return $this->hasMany(TransfusionReaction::class); }
}
