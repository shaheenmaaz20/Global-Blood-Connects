<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('blood_units', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donation_id')->constrained('donations')->cascadeOnDelete();
            $table->string('unit_number', 64)->unique();
            $table->string('component_type', 32); // whole_blood, red_cells, platelets, plasma, cryoprecipitate
            $table->foreignId('blood_group_id')->nullable()->constrained('blood_groups');
            $table->dateTime('collected_at');
            $table->dateTime('expires_at')->nullable();
            $table->decimal('volume_ml', 6, 2)->nullable();
            $table->string('storage_bag_type', 64)->nullable();
            $table->string('status', 32)->default('quarantined');
            // statuses: quarantined, testing, released, reserved, issued, discarded, recalled, expired
            $table->timestamps();
            $table->index(['status', 'expires_at']);
            $table->index(['component_type', 'status']);
        });

        Schema::connection('tenant')->create('blood_unit_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->string('test_code', 64); // hiv, hbsag, hcv, syphilis, malaria, blood_group_confirm
            $table->string('result_code', 32); // reactive, non_reactive, positive, negative, indeterminate
            $table->text('result_summary')->nullable();
            $table->string('method', 64)->nullable();
            $table->foreignId('performed_by')->nullable()->constrained('tenant_users');
            $table->foreignId('reviewed_by')->nullable()->constrained('tenant_users');
            $table->dateTime('tested_at');
            $table->dateTime('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['blood_unit_id', 'test_code']);
        });

        Schema::connection('tenant')->create('blood_unit_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->string('previous_status', 32);
            $table->string('new_status', 32);
            $table->string('reason', 255)->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('tenant_users');
            $table->timestamps();
            $table->index('blood_unit_id');
        });

        Schema::connection('tenant')->create('blood_components', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('parent_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->string('component_code', 64)->unique();
            $table->string('component_type', 32);
            $table->decimal('volume_ml', 6, 2)->nullable();
            $table->dateTime('expires_at')->nullable();
            $table->string('status', 32)->default('quarantined');
            $table->timestamps();
            $table->index(['parent_unit_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('blood_components');
        Schema::connection('tenant')->dropIfExists('blood_unit_status_history');
        Schema::connection('tenant')->dropIfExists('blood_unit_tests');
        Schema::connection('tenant')->dropIfExists('blood_units');
    }
};
