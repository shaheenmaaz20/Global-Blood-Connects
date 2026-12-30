<?php

namespace App\Central\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

final class PlatformUser extends Authenticatable
{
    use HasApiTokens, Notifiable, SoftDeletes;

    protected $connection = 'central';
    protected $table = 'platform_users';

    protected $fillable = [
        'uuid', 'name', 'email', 'password',
        'status', 'is_platform_admin', 'preferred_locale',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password'         => 'hashed',
            'is_platform_admin' => 'boolean',
            'email_verified_at' => 'immutable_datetime',
            'last_login_at'     => 'immutable_datetime',
        ];
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(InstitutionMembership::class, 'user_id');
    }
}
