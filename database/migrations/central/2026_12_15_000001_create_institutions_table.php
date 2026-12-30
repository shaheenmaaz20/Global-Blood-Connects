<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    protected $connection = 'central';

    public function up(): void
    {
        Schema::connection('central')->create('institutions', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('code', 40)->unique();
            $table->string('name', 180);
            $table->string('name_ur', 180)->nullable();
            $table->string('type', 30); // hospital, blood_bank, laboratory
            $table->string('status', 30)->default('pending');
            $table->char('country_code', 2)->default('PK');
            $table->string('city', 100)->nullable();
            $table->string('timezone', 64)->default('Asia/Karachi');
            $table->string('default_locale', 5)->default('en');
            $table->string('registration_number', 80)->nullable();
            $table->text('address')->nullable();
            $table->string('contact_phone', 30)->nullable();
            $table->string('contact_email', 180)->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::connection('central')->dropIfExists('institutions');
    }
};
