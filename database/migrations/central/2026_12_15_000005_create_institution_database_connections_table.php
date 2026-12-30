<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->create('institution_database_connections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->unique()->constrained('institutions')->cascadeOnDelete();
            $table->string('connection_key', 64)->unique();
            $table->string('database_identifier', 128);
            $table->string('secret_reference', 255); // cloud secret manager key — never store password here
            $table->string('region', 64)->nullable();
            $table->unsignedInteger('schema_version')->default(0);
            $table->string('provisioning_status', 32)->default('pending');
            $table->timestamp('last_migrated_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('institution_database_connections');
    }
};
