<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('storage_locations', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('location_code', 40)->unique();
            $table->string('storage_type', 32); // refrigerator, freezer, platelet_agitator, room_temp
            $table->decimal('temp_min_c', 5, 2)->nullable();
            $table->decimal('temp_max_c', 5, 2)->nullable();
            $table->string('status', 24)->default('active');
            $table->timestamps();
        });

        Schema::connection('tenant')->create('inventory_transactions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('blood_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->foreignId('storage_location_id')->nullable()->constrained('storage_locations');
            $table->string('transaction_type', 32);
            // types: received, quarantine_in, released, reserved, unreserved, issued, returned, discarded, recalled, transferred
            $table->uuid('reference_uuid')->nullable(); // reservation, issue, request UUID
            $table->foreignId('performed_by')->nullable()->constrained('tenant_users');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index(['blood_unit_id', 'transaction_type']);
        });

        Schema::connection('tenant')->create('inventory_reservations', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('blood_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->uuid('blood_request_uuid')->nullable();
            $table->string('status', 24)->default('reserved'); // reserved, released, issued, expired
            $table->foreignId('reserved_by')->nullable()->constrained('tenant_users');
            $table->timestamp('reserved_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('released_at')->nullable();
            $table->timestamps();
            $table->index(['blood_unit_id', 'status']);
        });

        Schema::connection('tenant')->create('temperature_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('storage_location_id')->constrained('storage_locations')->cascadeOnDelete();
            $table->decimal('temperature_c', 5, 2);
            $table->boolean('is_in_range')->default(true);
            $table->foreignId('recorded_by')->nullable()->constrained('tenant_users');
            $table->timestamp('recorded_at');
            $table->timestamps();
            $table->index(['storage_location_id', 'recorded_at']);
        });

        Schema::connection('tenant')->create('inventory_alerts', function (Blueprint $table) {
            $table->id();
            $table->string('alert_type', 64); // low_stock, expiry_approaching, temp_breach, unit_recalled
            $table->foreignId('blood_unit_id')->nullable()->constrained('blood_units');
            $table->foreignId('storage_location_id')->nullable()->constrained('storage_locations');
            $table->text('message');
            $table->string('status', 24)->default('open'); // open, acknowledged, resolved
            $table->foreignId('resolved_by')->nullable()->constrained('tenant_users');
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->index(['alert_type', 'status']);
        });

        Schema::connection('tenant')->create('discard_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('blood_unit_id')->constrained('blood_units')->cascadeOnDelete();
            $table->string('reason', 64); // expired, reactive_test, contamination, spillage, recall
            $table->text('notes')->nullable();
            $table->foreignId('discarded_by')->constrained('tenant_users');
            $table->timestamp('discarded_at');
            $table->timestamps();
            $table->index('blood_unit_id');
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('discard_records');
        Schema::connection('tenant')->dropIfExists('inventory_alerts');
        Schema::connection('tenant')->dropIfExists('temperature_logs');
        Schema::connection('tenant')->dropIfExists('inventory_reservations');
        Schema::connection('tenant')->dropIfExists('inventory_transactions');
        Schema::connection('tenant')->dropIfExists('storage_locations');
    }
};
