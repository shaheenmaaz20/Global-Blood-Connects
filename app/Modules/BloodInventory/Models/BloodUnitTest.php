<?php

namespace App\Modules\BloodInventory\Models;

use App\Modules\Shared\TenantModel;

final class BloodUnitTest extends TenantModel
{
    protected $table = 'blood_unit_tests';
    protected $casts = ['tested_at' => 'immutable_datetime', 'reviewed_at' => 'immutable_datetime'];
}
