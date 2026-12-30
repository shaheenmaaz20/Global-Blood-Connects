<?php

namespace App\Modules\Donors\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DonorContact extends TenantModel
{
    protected $table = 'donor_contacts';

    protected $hidden = ['phone_encrypted', 'email_encrypted'];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }
}
