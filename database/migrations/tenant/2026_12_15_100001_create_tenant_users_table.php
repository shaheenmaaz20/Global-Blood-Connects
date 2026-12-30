<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('tenant_users', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('central_user_uuid')->unique(); // links to central platform_users
            $table->string('staff_number', 40)->nullable()->unique();
            $table->string('display_name', 180);
            $table->string('department', 100)->nullable();
            $table->string('role', 50)->default('staff'); // admin, staff, lab, viewer
            $table->string('status', 24)->default('active');
            $table->timestamps();
        });

        Schema::connection('tenant')->create('blood_groups', function (Blueprint $table) {
            $table->id();
            $table->string('abo_group', 3); // A, B, AB, O
            $table->string('rh_type', 8);   // positive, negative
            $table->string('label', 10);    // A+, B-, etc.
            $table->timestamps();
            $table->unique(['abo_group', 'rh_type']);
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('blood_groups');
        Schema::connection('tenant')->dropIfExists('tenant_users');
    }
};
