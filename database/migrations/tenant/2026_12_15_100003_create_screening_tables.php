<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('donation_rules', function (Blueprint $table) {
            $table->id();
            $table->string('rule_code', 64)->unique();
            $table->string('donation_type', 32);
            $table->unsignedInteger('interval_days');
            $table->unsignedSmallInteger('min_age')->default(18);
            $table->unsignedSmallInteger('max_age')->default(65);
            $table->decimal('min_weight_kg', 5, 2)->default(50.0);
            $table->decimal('min_haemoglobin', 4, 1)->default(12.5);
            $table->string('rule_version', 20);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('tenant_users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('donor_screenings', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->date('screening_date');
            $table->string('assessment_status', 32); // approved, deferred_temporary, deferred_permanent
            $table->decimal('haemoglobin', 4, 1)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->decimal('blood_pressure_systolic', 5, 1)->nullable();
            $table->decimal('blood_pressure_diastolic', 5, 1)->nullable();
            $table->decimal('pulse', 5, 1)->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->foreignId('screened_by')->nullable()->constrained('tenant_users');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['donor_id', 'screening_date']);
        });

        Schema::connection('tenant')->create('screening_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('screening_id')->constrained('donor_screenings')->cascadeOnDelete();
            $table->string('question_code', 64);
            $table->string('answer', 10); // yes, no, na
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['screening_id', 'question_code']);
        });

        Schema::connection('tenant')->create('eligibility_assessments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->foreignId('screening_id')->nullable()->constrained('donor_screenings');
            $table->string('decision', 32); // eligible, deferred_temporary, deferred_permanent, ineligible
            $table->string('rule_version', 20)->nullable();
            $table->text('reason')->nullable();
            $table->date('defer_until')->nullable();
            $table->foreignId('assessed_by')->constrained('tenant_users');
            $table->timestamp('assessed_at');
            $table->timestamps();
            $table->index(['donor_id', 'assessed_at']);
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('eligibility_assessments');
        Schema::connection('tenant')->dropIfExists('screening_answers');
        Schema::connection('tenant')->dropIfExists('donor_screenings');
        Schema::connection('tenant')->dropIfExists('donation_rules');
    }
};
