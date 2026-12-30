<?php

namespace App\Modules\Donations\Models;

use App\Modules\Shared\TenantModel;

final class DonationAdverseEvent extends TenantModel
{
    protected $table = 'donation_adverse_events';
    protected $casts = ['occurred_at' => 'immutable_datetime'];
}
