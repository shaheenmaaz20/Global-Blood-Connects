<?php

namespace App\Modules\BloodRequests\Models;

use App\Modules\Shared\TenantModel;

final class TransfusionReaction extends TenantModel
{
    protected $table = 'transfusion_reactions';
    protected $casts = ['reported_at' => 'immutable_datetime'];
}
