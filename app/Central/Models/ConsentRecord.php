<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class ConsentRecord extends Model
{
    protected $connection = 'central';
    protected $table = 'consent_records';

    protected $fillable = [
        'uuid', 'donor_id', 'institution_id', 'purpose',
        'status', 'policy_version', 'granted_at', 'expires_at',
        'revoked_at', 'evidence_reference',
    ];

    protected $casts = [
        'granted_at' => 'immutable_datetime',
        'expires_at' => 'immutable_datetime',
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
