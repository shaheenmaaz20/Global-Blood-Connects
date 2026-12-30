<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('donors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->uuid('central_donor_uuid')->index(); // logical reference — no cross-DB FK
            $table->string('local_donor_number', 40)->unique();
            $table->string('status', 24)->default('active');
            $table->string('preferred_locale', 5)->default('en');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('tenant')->create('donor_contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->unique()->constrained('donors')->cascadeOnDelete();
            $table->longText('phone_encrypted')->nullable();
            $table->longText('email_encrypted')->nullable();
            $table->text('address')->nullable();
            $table->string('city', 100)->nullable();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('donor_blood_group_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->foreignId('blood_group_id')->constrained('blood_groups');
            $table->foreignId('verified_by')->nullable()->constrained('tenant_users');
            $table->timestamp('verified_at');
            $table->boolean('is_current')->default(true);
            $table->timestamps();
            $table->index(['donor_id', 'is_current']);
        });

        Schema::connection('tenant')->create('donor_reported_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->date('reported_date');
            $table->string('donation_type', 32)->nullable(); // whole_blood, platelets, plasma
            $table->string('facility_name', 180)->nullable();
            $table->string('facility_city', 100)->nullable();
            $table->string('verification_status', 32)->default('pending'); // pending, verified, rejected
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('tenant_users');
            $table->boolean('declaration_accepted')->default(false);
            $table->timestamps();
            $table->index(['donor_id', 'verification_status']);
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('donor_reported_history');
        Schema::connection('tenant')->dropIfExists('donor_blood_group_results');
        Schema::connection('tenant')->dropIfExists('donor_contacts');
        Schema::connection('tenant')->dropIfExists('donors');
    }
};
