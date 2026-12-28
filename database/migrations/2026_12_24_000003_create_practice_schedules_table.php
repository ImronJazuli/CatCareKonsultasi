<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $singleRoom = (string) config('catcare.clinic_room_name', 'Ruang Pemeriksaan Klinik');

        Schema::create('practice_schedules', function (Blueprint $table) use ($singleRoom) {
            $table->id();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week'); // 1 (Senin) .. 7 (Minggu)
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room_name', 80)->default($singleRoom);
            $table->unsignedSmallInteger('quota')->default(8);
            $table->boolean('is_active')->default(true);
            $table->string('notes', 160)->nullable();
            $table->timestamps();

            $table->index(['day_of_week', 'is_active']);
            $table->index(['doctor_id', 'day_of_week']);
        });

        // Klinik BCR Petcare hanya memiliki 1 ruang pemeriksaan tunggal.
        if (Schema::hasTable('doctor_profiles')) {
            DB::table('doctor_profiles')->update([
                'room_name' => $singleRoom,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('practice_schedules');
    }
};
