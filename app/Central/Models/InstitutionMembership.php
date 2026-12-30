<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class InstitutionMembership extends Model
{
    protected $connection = 'central';
    protected $table = 'institution_memberships';

    protected $fillable = [
        'institution_id', 'user_id', 'role_code', 'status',
        'approved_at', 'approved_by',
    ];

    protected $casts = [
        'approved_at' => 'immutable_datetime',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(PlatformUser::class, 'user_id');
    }
}
