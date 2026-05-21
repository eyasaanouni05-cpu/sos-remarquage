<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
       Schema::create('users', function (Blueprint $table) {
    $table->id();

    $table->string('name');
    $table->string('email')->unique(); // ❌ no nullable

    $table->string('phone')->nullable();

    $table->string('password');

    $table->enum('role', ['client', 'towing', 'admin'])->default('client');

    $table->string('address')->nullable();
    $table->string('vehicle_model')->nullable();
    $table->string('vehicle_plate')->nullable();

    $table->timestamp('email_verified_at')->nullable();
    $table->timestamp('phone_verified_at')->nullable();

    $table->rememberToken();
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};