<?php

namespace App\Modules\BloodRequests\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

final class Patient extends TenantModel
{
    use SoftDeletes;

    protected $table = 'patients';

    protected $hidden = ['name_encrypted', 'mrn_encrypted'];

    public function bloodRequests(): HasMany { return $this->hasMany(BloodRequest::class); }

    public function issueRecords(): HasMany { return $this->hasMany(BloodIssueRecord::class); }
}
