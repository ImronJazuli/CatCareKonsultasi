<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('species', 32);
            $table->string('breed', 80)->nullable();
            $table->string('gender', 16)->nullable();
            $table->string('color_markings', 80)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('age_text', 60)->nullable();
            $table->decimal('weight_kg', 5, 2)->nullable();
            $table->boolean('is_sterilized')->nullable();
            $table->string('microchip_number', 60)->nullable();
            $table->string('vaccination_status', 24)->default('belum');
            $table->text('vaccine_history')->nullable();
            $table->text('allergies')->nullable();
            $table->text('medical_notes')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'species']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pets');
    }
};
