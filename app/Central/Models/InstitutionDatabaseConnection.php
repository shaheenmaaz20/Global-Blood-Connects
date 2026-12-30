<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class InstitutionDatabaseConnection extends Model
{
    protected $connection = 'central';
    protected $table = 'institution_database_connections';

    protected $fillable = [
        'institution_id', 'connection_key', 'database_identifier',
        'secret_reference', 'region', 'schema_version',
        'provisioning_status', 'last_migrated_at',
    ];

    protected $hidden = ['secret_reference'];

    protected $casts = [
        'last_migrated_at' => 'immutable_datetime',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
}
