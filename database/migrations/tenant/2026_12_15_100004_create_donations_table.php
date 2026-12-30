<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('donation_appointments', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->dateTime('scheduled_at');
            $table->string('donation_type', 32);
            $table->string('status', 32)->default('scheduled');
            $table->timestamps();
            $table->index(['donor_id', 'scheduled_at']);
        });

        Schema::connection('tenant')->create('donations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->uuid('central_donor_uuid')->index();
            $table->foreignId('appointment_id')->nullable()->constrained('donation_appointments');
            $table->string('donation_number', 50)->unique();
            $table->string('donation_type', 32); // whole_blood, platelets, plasma, double_red_cells
            $table->dateTime('donation_date');
            $table->string('status', 32)->default('registered');
            $table->foreignId('created_by')->nullable()->constrained('tenant_users');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['donor_id', 'donation_date']);
            $table->index(['central_donor_uuid', 'donation_date']);
        });

        Schema::connection('tenant')->create('collection_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->unique()->constrained('donations')->cascadeOnDelete();
            $table->dateTime('collection_date');
            $table->decimal('volume_ml', 6, 2)->nullable();
            $table->string('arm_used', 10)->nullable(); // left, right
            $table->string('needle_gauge', 10)->nullable();
            $table->decimal('collection_duration_mins', 5, 2)->nullable();
            $table->foreignId('collected_by')->nullable()->constrained('tenant_users');
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::connection('tenant')->create('donation_adverse_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donation_id')->constrained('donations')->cascadeOnDelete();
            $table->string('event_type', 64); // vasovagal, haematoma, nerve_injury, citrate_reaction
            $table->string('severity', 20); // mild, moderate, severe
            $table->text('notes')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('tenant_users');
            $table->timestamp('occurred_at');
            $table->timestamps();
            $table->index('donation_id');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('donation_adverse_events');
        Schema::connection('tenant')->dropIfExists('collection_sessions');
        Schema::connection('tenant')->dropIfExists('donations');
        Schema::connection('tenant')->dropIfExists('donation_appointments');
    }
};
