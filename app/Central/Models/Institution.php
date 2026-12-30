<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Institution extends Model
{
    use SoftDeletes;

    protected $connection = 'central';
    protected $table = 'institutions';

    protected $fillable = [
        'uuid', 'code', 'name', 'name_ur', 'type', 'status',
        'country_code', 'city', 'timezone', 'default_locale',
        'registration_number', 'address', 'contact_phone', 'contact_email',
        'approved_at', 'approved_by',
    ];

    protected $casts = [
        'approved_at' => 'immutable_datetime',
    ];

    public function domains(): HasMany
    {
        return $this->hasMany(InstitutionDomain::class);
    }

    public function databaseConnection(): HasOne
    {
        return $this->hasOne(InstitutionDatabaseConnection::class);
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(InstitutionMembership::class);
    }
}
