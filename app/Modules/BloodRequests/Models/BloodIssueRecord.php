<?php

namespace App\Modules\BloodRequests\Models;

use App\Modules\Shared\TenantModel;
use Illuminate\Database\Eloquent\Relations\HasOne;

final class BloodIssueRecord extends TenantModel
{
    protected $table = 'blood_issue_records';

    protected $casts = ['issued_at' => 'immutable_datetime'];

    public function transfusion(): HasOne { return $this->hasOne(TransfusionRecord::class, 'issue_record_id'); }
}
