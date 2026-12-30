<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->create('central_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->uuid('event_uuid')->unique();
            $table->uuid('actor_uuid')->nullable();
            $table->string('action', 100);
            $table->string('resource_type', 100);
            $table->uuid('resource_uuid')->nullable();
            $table->string('outcome', 24); // success, failure
            $table->string('correlation_id', 64)->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('occurred_at');
            $table->index(['resource_type', 'resource_uuid']);
            $table->index(['actor_uuid', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('central_audit_logs');
    }
};
