<?php

namespace App\Modules\Donations\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class Donation extends TenantModel
{
    protected $table = 'donations';

    protected $casts = ['donation_date' => 'immutable_datetime'];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Donors\Models\Donor::class);
    }

    public function collectionSession(): HasOne { return $this->hasOne(CollectionSession::class); }

    public function adverseEvents(): HasMany { return $this->hasMany(DonationAdverseEvent::class); }

    public function bloodUnits(): HasMany
    {
        return $this->hasMany(\App\Modules\BloodInventory\Models\BloodUnit::class);
    }
}
