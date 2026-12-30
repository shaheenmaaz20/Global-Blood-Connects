<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Disable Sanctum's stateful (session-based) guard fallback — this is a
        // token-only API; session-based auth is not used. Pointing sanctum.guard
        // back at 'api' would create infinite recursion (api→sanctum→api→…).
        config(['sanctum.guard' => []]);
    }
}
