<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class DonorIdentifier extends Model
{
    protected $connection = 'central';
    protected $table = 'donor_identifiers';

    protected $fillable = ['donor_id', 'identifier_type', 'identifier_hash'];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class);
    }
}
