<?php

namespace App\Modules\BloodInventory\Models;

use App\Modules\Shared\TenantModel;

final class BloodComponent extends TenantModel
{
    protected $table = 'blood_components';
    protected $casts = ['expires_at' => 'immutable_datetime'];
}
