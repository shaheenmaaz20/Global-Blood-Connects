<?php

namespace App\Modules\BloodInventory\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class BloodUnit extends TenantModel
{
    protected $table = 'blood_units';

    protected $casts = [
        'collected_at' => 'immutable_datetime',
        'expires_at'   => 'immutable_datetime',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(\App\Modules\Donations\Models\Donation::class);
    }

    public function tests(): HasMany { return $this->hasMany(BloodUnitTest::class); }

    public function statusHistory(): HasMany { return $this->hasMany(BloodUnitStatusHistory::class); }

    public function components(): HasMany { return $this->hasMany(BloodComponent::class, 'parent_unit_id'); }

    public function inventoryTransactions(): HasMany { return $this->hasMany(InventoryTransaction::class); }
}
