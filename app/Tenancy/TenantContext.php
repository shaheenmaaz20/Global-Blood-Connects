<?php

namespace App\Tenancy;

use App\Central\Models\Institution;
use LogicException;

final class TenantContext
{
    private ?Institution $institution = null;

    public function set(Institution $institution): void
    {
        $this->institution = $institution;
    }

    public function get(): Institution
    {
        return $this->institution
            ?? throw new LogicException('Tenant context is not initialized.');
    }

    public function has(): bool
    {
        return $this->institution !== null;
    }

    public function clear(): void
    {
        $this->institution = null;
    }
}
