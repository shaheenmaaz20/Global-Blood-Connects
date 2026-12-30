<?php

namespace Database\Seeders;

use App\Central\Models\PlatformUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CentralSeeder extends Seeder
{
    public function run(): void
    {
        // Super admin account
        PlatformUser::query()->firstOrCreate(
            ['email' => 'admin@bloodbank.local'],
            [
                'uuid'              => (string) Str::uuid(),
                'name'              => 'Super Admin',
                'password'          => Hash::make('Admin@123456'),
                'is_platform_admin' => true,
                'status'            => 'active',
                'preferred_locale'  => 'en',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Central seeder: super admin created (admin@bloodbank.local / Admin@123456)');
        $this->command->warn('Change the super admin password immediately in production!');
    }
}
