<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doctor_consultations', function (Blueprint $table) {
            if (! Schema::hasColumn('doctor_consultations', 'pet_id')) {
                $table->foreignId('pet_id')->nullable()->after('customer_id')->constrained('pets')->nullOnDelete();
            }
            if (! Schema::hasColumn('doctor_consultations', 'status_updated_at')) {
                $table->timestamp('status_updated_at')->nullable()->after('handled_at');
            }
        });

        Schema::create('consultation_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consultation_id')->constrained('doctor_consultations')->cascadeOnDelete();
            $table->foreignId('sender_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('sender_role', 20); // customer | dokter
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            $table->index(['consultation_id', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consultation_messages');

        Schema::table('doctor_consultations', function (Blueprint $table) {
            if (Schema::hasColumn('doctor_consultations', 'pet_id')) {
                $table->dropConstrainedForeignId('pet_id');
            }
            if (Schema::hasColumn('doctor_consultations', 'status_updated_at')) {
                $table->dropColumn('status_updated_at');
            }
        });
    }
};
