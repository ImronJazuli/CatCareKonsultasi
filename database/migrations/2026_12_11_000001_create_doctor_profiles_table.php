<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('title', 80)->nullable();
            $table->string('sip_number', 80)->nullable();
            $table->string('specialization', 120)->default('Kucing & Anjing (Umum)');
            $table->string('practice_days', 120)->default('Senin – Sabtu');
            $table->string('practice_hours', 80)->default('09:00 – 17:00 WIB');
            $table->string('room_name', 60)->default('Poli Hewan 1');
            $table->boolean('is_available')->default(true);
            $table->text('bio')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
