<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_consultations', function (Blueprint $table) {
            $table->id();
            $table->string('queue_code', 40)->unique();
            $table->foreignId('customer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name', 120);
            $table->string('pet_name', 80);
            $table->string('pet_type', 24)->default('Kucing');
            $table->string('pet_age', 60)->nullable();
            $table->string('urgency', 20)->default('PANTAU')->index();
            $table->string('status', 20)->default('menunggu')->index();
            $table->string('visit_type', 32)->default('Skrining AI');
            $table->timestamp('scheduled_at')->nullable();
            $table->text('complaint');
            $table->text('doctor_notes')->nullable();
            $table->text('action_plan')->nullable();
            $table->foreignId('recommended_product_id')->nullable()->constrained('products')->nullOnDelete();
            $table->string('recommended_dosage', 160)->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_consultations');
    }
};
