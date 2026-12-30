<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'tenant';

    public function up(): void
    {
        Schema::connection('tenant')->create('outbox_events', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_uuid')->unique();
            $table->string('event_type', 100);
            $table->uuid('aggregate_uuid');
            $table->json('payload');
            $table->unsignedInteger('attempts')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamp('available_at')->nullable();
            $table->text('last_error')->nullable();
            $table->timestamps();
            $table->index(['published_at', 'available_at']);
        });

        Schema::connection('tenant')->create('integration_logs', function (Blueprint $table) {
            $table->id();
            $table->string('integration_type', 64);
            $table->string('direction', 10); // inbound, outbound
            $table->string('event_type', 100);
            $table->string('correlation_id', 64)->nullable();
            $table->string('status', 24); // success, failure
            $table->json('summary')->nullable();
            $table->timestamps();
            $table->index(['integration_type', 'created_at']);
        });

        Schema::connection('tenant')->create('tenant_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_uuid')->unique();
            $table->uuid('actor_uuid')->nullable();
            $table->string('action', 100);
            $table->string('resource_type', 100);
            $table->uuid('resource_uuid')->nullable();
            $table->string('outcome', 24);
            $table->string('correlation_id', 64)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at');
            $table->index(['resource_type', 'resource_uuid']);
            $table->index(['actor_uuid', 'occurred_at']);
        });

        Schema::connection('tenant')->create('consent_evidence', function (Blueprint $table) {
            $table->id();
            $table->uuid('central_donor_uuid')->index();
            $table->string('consent_type', 64);
            $table->string('policy_version', 32);
            $table->string('evidence_reference', 255)->nullable();
            $table->timestamp('captured_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('tenant')->dropIfExists('consent_evidence');
        Schema::connection('tenant')->dropIfExists('tenant_audit_logs');
        Schema::connection('tenant')->dropIfExists('integration_logs');
        Schema::connection('tenant')->dropIfExists('outbox_events');
    }
};
