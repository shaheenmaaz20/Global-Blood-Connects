<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Donor extends Model
{
    use SoftDeletes;

    protected $connection = 'central';
    protected $table = 'donors';

    protected $fillable = [
        'uuid', 'donor_number', 'full_name', 'full_name_ur',
        'phone_encrypted', 'email_encrypted', 'cnic_hash',
        'gender', 'date_of_birth_encrypted', 'blood_group_verified',
        'preferred_locale', 'status',
    ];

    protected $hidden = [
        'phone_encrypted', 'email_encrypted',
        'cnic_hash', 'date_of_birth_encrypted',
    ];

    protected $casts = [
        'verified_at' => 'immutable_datetime',
    ];

    public function identifiers(): HasMany
    {
        return $this->hasMany(DonorIdentifier::class);
    }

    public function institutionLinks(): HasMany
    {
        return $this->hasMany(DonorInstitutionLink::class);
    }

    public function consentRecords(): HasMany
    {
        return $this->hasMany(ConsentRecord::class);
    }
}
