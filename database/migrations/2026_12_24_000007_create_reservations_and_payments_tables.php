<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->string('reservation_code', 40)->unique();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('pet_id')->constrained('pets')->restrictOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('schedule_id')->nullable()->constrained('practice_schedules')->nullOnDelete();
            $table->foreignId('consultation_id')->nullable()->constrained('doctor_consultations')->nullOnDelete();
            $table->timestamp('scheduled_at');
            $table->text('complaint_summary')->nullable();
            $table->string('status', 32)->default('pending_dp')->index();
            $table->unsignedBigInteger('dp_amount');
            $table->unsignedBigInteger('total_fee')->default(150000);
            $table->string('qr_token', 64)->nullable()->unique();
            $table->timestamp('qr_issued_at')->nullable();
            $table->timestamp('dp_paid_at')->nullable();
            $table->timestamp('confirmed_at')->nullable();
            $table->timestamp('attended_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->timestamps();

            $table->index(['schedule_id', 'scheduled_at', 'status']);
        });

        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->string('payment_code', 40)->unique();
            $table->foreignId('reservation_id')->constrained('reservations')->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->restrictOnDelete();
            $table->string('type', 20); // dp | pelunasan
            $table->unsignedBigInteger('amount');
            $table->string('payment_channel', 40)->nullable();
            $table->string('midtrans_order_id', 80)->nullable()->unique();
            $table->string('snap_token', 255)->nullable();
            $table->string('snap_redirect_url', 500)->nullable();
            $table->string('status', 32)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->string('verification_note', 255)->nullable();
            $table->json('gateway_payload')->nullable();
            $table->timestamp('status_updated_at')->nullable();
            $table->timestamps();

            $table->index(['reservation_id', 'type', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('reservations');
    }
};
