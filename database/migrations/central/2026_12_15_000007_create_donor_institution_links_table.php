<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->create('donor_institution_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('donors')->cascadeOnDelete();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->uuid('local_donor_uuid');
            $table->string('status', 24)->default('active');
            $table->timestamp('linked_at')->useCurrent();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->unique(['donor_id', 'institution_id']);
            $table->unique(['institution_id', 'local_donor_uuid']);
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('donor_institution_links');
    }
};
