<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->create('consent_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('purpose', 64); // data_sharing, donation_history_verification
            $table->string('status', 24)->default('granted');
            $table->string('policy_version', 32);
            $table->timestamp('granted_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->string('evidence_reference', 255)->nullable();
            $table->timestamps();
            $table->index(['donor_id', 'institution_id', 'purpose', 'status'], 'consent_lookup_idx');
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('consent_records');
    }
};
