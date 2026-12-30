<?php

namespace App\Modules\BloodInventory\Models;

use App\Modules\Shared\TenantModel;

final class InventoryTransaction extends TenantModel
{
    protected $table = 'inventory_transactions';
}
