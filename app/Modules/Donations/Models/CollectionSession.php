<?php

namespace App\Modules\Donations\Models;

use App\Modules\Shared\TenantModel;

final class CollectionSession extends TenantModel
{
    protected $table = 'collection_sessions';
    protected $casts = ['collection_date' => 'immutable_datetime'];
}
