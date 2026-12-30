<?php

namespace App\Modules\BloodRequests\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class BloodRequest extends TenantModel
{
    protected $table = 'blood_requests';

    public function patient(): BelongsTo { return $this->belongsTo(Patient::class); }

    public function items(): HasMany { return $this->hasMany(BloodRequestItem::class); }
}
