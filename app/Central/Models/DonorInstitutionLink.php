<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DonorInstitutionLink extends Model
{
    protected $connection = 'central';
    protected $table = 'donor_institution_links';

    protected $fillable = [
        'donor_id', 'institution_id', 'local_donor_uuid', 'status',
        'linked_at', 'revoked_at',
    ];

    protected $casts = [
        'linked_at'  => 'immutable_datetime',
        'revoked_at' => 'immutable_datetime',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
