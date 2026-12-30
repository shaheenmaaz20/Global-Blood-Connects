<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class InstitutionDomain extends Model
{
    protected $connection = 'central';
    protected $table = 'institution_domains';

    protected $fillable = [
        'institution_id', 'host', 'is_verified', 'verified_at',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'verified_at' => 'immutable_datetime',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
