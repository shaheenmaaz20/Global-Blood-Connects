<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('patients', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('local_patient_number', 60)->unique();
            $table->longText('name_encrypted')->nullable();
            $table->longText('mrn_encrypted')->nullable(); // Medical Record Number
            $table->foreignId('blood_group_id')->nullable()->constrained('blood_groups');
            $table->string('gender', 10)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('tenant')->create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('request_number', 50)->unique();
            $table->foreignId('patient_id')->nullable()->constrained('patients');
            $table->foreignId('blood_group_id')->nullable()->constrained('blood_groups');
            $table->string('priority', 20)->default('routine'); // routine, urgent, emergency
            $table->string('status', 32)->default('pending');
            // statuses: pending, processing, partially_fulfilled, fulfilled, cancelled
            $table->string('clinical_indication', 255)->nullable();
            $table->foreignId('requested_by')->nullable()->constrained('tenant_users');
            $table->string('idempotency_key', 64)->nullable()->unique();
            $table->timestamps();
            $table->index(['status', 'priority']);
            $table->index('patient_id');
        });

        Schema::connection('tenant')->create('blood_request_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_request_id')->constrained('blood_requests')->cascadeOnDelete();
            $table->string('component_type', 32);
            $table->string('abo_group', 3)->nullable();
            $table->string('rh_type', 8)->nullable();
            $table->unsignedSmallInteger('quantity_requested');
            $table->unsignedSmallInteger('quantity_fulfilled')->default(0);
            $table->string('status', 24)->default('pending');
            $table->timestamps();
            $table->index('blood_request_id');
        });

        Schema::connection('tenant')->create('blood_compatibility_checks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('request_item_id')->constrained('blood_request_items')->cascadeOnDelete();
            $table->foreignId('blood_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->string('result', 32)->nullable(); // compatible, incompatible, pending_review
            $table->text('notes')->nullable();
            $table->foreignId('checked_by')->nullable()->constrained('tenant_users');
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
            $table->unique(['request_item_id', 'blood_unit_id']);
        });

        Schema::connection('tenant')->create('blood_issue_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('blood_unit_id')->unique()->constrained('blood_units')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients');
            $table->foreignId('blood_request_id')->nullable()->constrained('blood_requests');
            $table->string('idempotency_key', 64)->nullable()->unique();
            $table->foreignId('issued_by')->constrained('tenant_users');
            $table->timestamp('issued_at');
            $table->timestamps();
            $table->index(['patient_id', 'issued_at']);
        });

        Schema::connection('tenant')->create('transfusion_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('issue_record_id')->unique()->constrained('blood_issue_records')->cascadeOnDelete();
            $table->foreignId('patient_id')->constrained('patients');
            $table->string('transfusion_status', 32); // completed, partial, not_transfused
            $table->dateTime('started_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->foreignId('administered_by')->nullable()->constrained('tenant_users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('transfusion_reactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfusion_record_id')->constrained('transfusion_records')->cascadeOnDelete();
            $table->string('reaction_type', 64);
            $table->string('severity', 20); // mild, moderate, severe, life_threatening
            $table->text('description')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('tenant_users');
            $table->timestamp('reported_at');
            $table->timestamps();
        });

        Schema::connection('tenant')->create('blood_unit_returns', function (Blueprint $table) {
            $table->id();
            $table->foreignId('issue_record_id')->unique()->constrained('blood_issue_records')->cascadeOnDelete();
            $table->string('return_reason', 64);
            $table->text('notes')->nullable();
            $table->foreignId('returned_by')->constrained('tenant_users');
            $table->timestamp('returned_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('blood_unit_returns');
        Schema::connection('tenant')->dropIfExists('transfusion_reactions');
        Schema::connection('tenant')->dropIfExists('transfusion_records');
        Schema::connection('tenant')->dropIfExists('blood_issue_records');
        Schema::connection('tenant')->dropIfExists('blood_compatibility_checks');
        Schema::connection('tenant')->dropIfExists('blood_request_items');
        Schema::connection('tenant')->dropIfExists('blood_requests');
        Schema::connection('tenant')->dropIfExists('patients');
    }
};
