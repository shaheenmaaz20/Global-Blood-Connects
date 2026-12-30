<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TenantBloodGroupSeeder extends Seeder
{
    public function run(): void
    {
        $groups = [
            ['abo_group' => 'A',  'rh_type' => 'positive', 'label' => 'A+'],
            ['abo_group' => 'A',  'rh_type' => 'negative',  'label' => 'A-'],
            ['abo_group' => 'B',  'rh_type' => 'positive', 'label' => 'B+'],
            ['abo_group' => 'B',  'rh_type' => 'negative',  'label' => 'B-'],
            ['abo_group' => 'AB', 'rh_type' => 'positive', 'label' => 'AB+'],
            ['abo_group' => 'AB', 'rh_type' => 'negative',  'label' => 'AB-'],
            ['abo_group' => 'O',  'rh_type' => 'positive', 'label' => 'O+'],
            ['abo_group' => 'O',  'rh_type' => 'negative',  'label' => 'O-'],
        ];

        foreach ($groups as $g) {
            DB::connection('tenant')->table('blood_groups')->updateOrInsert(
                ['abo_group' => $g['abo_group'], 'rh_type' => $g['rh_type']],
                array_merge($g, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $this->command->info('Blood groups seeded.');
    }
}
