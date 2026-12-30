<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->create('donors', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('donor_number', 32)->unique();
            $table->string('full_name', 180);
            $table->string('full_name_ur', 180)->nullable();
            $table->longText('phone_encrypted')->nullable();
            $table->longText('email_encrypted')->nullable();
            $table->longText('cnic_hash')->nullable();      // keyed HMAC only
            $table->string('gender', 10)->nullable();
            $table->longText('date_of_birth_encrypted')->nullable();
            $table->string('blood_group_verified', 10)->nullable(); // set only by clinical result
            $table->string('preferred_locale', 5)->default('en');
            $table->string('status', 32)->default('pending_verification');
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'preferred_locale']);
        });

        Schema::connection('central')->create('donor_identifiers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->string('identifier_type', 40); // cnic_hmac, passport_hmac
            $table->string('identifier_hash', 128); // keyed HMAC
            $table->timestamps();
            $table->unique(['identifier_type', 'identifier_hash']);
            $table->index('donor_id');
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('donor_identifiers');
        Schema::connection('central')->dropIfExists('donors');
    }
};
