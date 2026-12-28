<?php

namespace Tests\Feature;

use App\Models\DoctorProfile;
use App\Models\PracticeSchedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PracticeScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_clinic_room_is_enforced_and_doctor_can_manage_own_slots(): void
    {
        $dokter = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);
        DoctorProfile::create([
            'user_id' => $dokter->id,
            'specialization' => 'Penyakit Dalam Kucing',
            'practice_days' => 'Senin',
            'practice_hours' => '09:00 – 12:00 WIB',
            'room_name' => 'Poli Lama 99',
            'is_available' => true,
        ]);

        // DoctorProfile automatically normalizes room_name to single clinic room
        $this->assertDatabaseHas('doctor_profiles', [
            'user_id' => $dokter->id,
            'room_name' => config('catcare.clinic_room_name'),
        ]);

        // Doctor creates slot on Monday 08:00 - 13:00
        $res = $this->actingAs($dokter)->postJson(route('dokter.practice-schedules.store'), [
            'day_of_week' => 1,
            'start_time' => '08:00',
            'end_time' => '13:00',
            'quota' => 10,
            'is_active' => true,
            'notes' => 'Shift Pagi Klinik',
        ]);

        $res->assertCreated()
            ->assertJsonPath('schedule.roomName', config('catcare.clinic_room_name'))
            ->assertJsonPath('schedule.dayOfWeek', 1);

        $slot = PracticeSchedule::query()->firstOrFail();
        $this->assertSame(config('catcare.clinic_room_name'), $slot->room_name);

        // DoctorProfile summary automatically synced from active schedule slots
        $dokter->refresh();
        $this->assertSame('Senin', $dokter->doctorProfile->practice_days);
        $this->assertSame('08:00 – 13:00 WIB', $dokter->doctorProfile->practice_hours);

        // Doctor updates own slot quota and time
        $this->actingAs($dokter)
            ->patchJson(route('dokter.practice-schedules.update', $slot), [
                'start_time' => '09:00',
                'end_time' => '14:00',
                'quota' => 12,
                'is_active' => true,
            ])
            ->assertOk()
            ->assertJsonPath('schedule.quota', 12);

        $dokter->refresh();
        $this->assertSame('09:00 – 14:00 WIB', $dokter->doctorProfile->practice_hours);

        // Doctor deletes own slot
        $this->actingAs($dokter)
            ->deleteJson(route('dokter.practice-schedules.destroy', $slot))
            ->assertOk();

        $this->assertDatabaseMissing('practice_schedules', ['id' => $slot->id]);
    }

    public function test_overlapping_active_slots_in_single_clinic_room_are_rejected(): void
    {
        $drNadia = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);
        $drBagas = User::factory()->dokter()->create(['name' => 'drh. Bagas Prakoso']);

        PracticeSchedule::create([
            'doctor_id' => $drNadia->id,
            'day_of_week' => 2,
            'start_time' => '08:00:00',
            'end_time' => '13:00:00',
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => 10,
            'is_active' => true,
        ]);

        // dr. Bagas tries to schedule 12:00 - 16:00 on Tuesday (collides in the 1 clinic room)
        $conflictRes = $this->actingAs($drBagas)->postJson(route('dokter.practice-schedules.store'), [
            'day_of_week' => 2,
            'start_time' => '12:00',
            'end_time' => '16:00',
            'quota' => 8,
            'is_active' => true,
        ]);

        $conflictRes->assertStatus(422)
            ->assertJsonValidationErrors(['start_time']);

        // Adjacent back-to-back slot 13:00 - 18:00 does NOT overlap and succeeds
        $okRes = $this->actingAs($drBagas)->postJson(route('dokter.practice-schedules.store'), [
            'day_of_week' => 2,
            'start_time' => '13:00',
            'end_time' => '18:00',
            'quota' => 8,
            'is_active' => true,
        ]);

        $okRes->assertCreated();

        // Inactive draft slot on overlapping time does NOT block
        $draftRes = $this->actingAs($drBagas)->postJson(route('dokter.practice-schedules.store'), [
            'day_of_week' => 2,
            'start_time' => '10:00',
            'end_time' => '12:00',
            'quota' => 5,
            'is_active' => false,
        ]);

        $draftRes->assertCreated();
    }

    public function test_doctor_cannot_edit_other_doctors_slot_while_admin_can_manage_all_without_medical_notes_access(): void
    {
        $drNadia = User::factory()->dokter()->create(['name' => 'drh. Nadia']);
        $drBagas = User::factory()->dokter()->create(['name' => 'drh. Bagas']);
        $admin = User::factory()->admin()->create();
        $customer = User::factory()->customer()->create();

        $slot = PracticeSchedule::create([
            'doctor_id' => $drNadia->id,
            'day_of_week' => 3,
            'start_time' => '08:00:00',
            'end_time' => '12:00:00',
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => 8,
            'is_active' => true,
        ]);

        // Another doctor is forbidden from modifying or deleting dr. Nadia's slot
        $this->actingAs($drBagas)
            ->patchJson(route('dokter.practice-schedules.update', $slot), ['quota' => 20])
            ->assertStatus(403);

        $this->actingAs($drBagas)
            ->deleteJson(route('dokter.practice-schedules.destroy', $slot))
            ->assertStatus(403);

        // Customer is forbidden from schedule admin/doctor routes
        $this->actingAs($customer)->get(route('admin.schedules.index'))->assertStatus(403);
        $this->actingAs($customer)->postJson(route('dokter.practice-schedules.store'), [])->assertStatus(403);

        // Admin can open /admin/schedules and add non-conflicting slots for doctors
        $this->actingAs($admin)->get(route('admin.schedules.index'))->assertOk();

        $this->actingAs($admin)
            ->postJson(route('dokter.practice-schedules.store'), [
                'workspace' => 'admin',
                'doctor_id' => $drBagas->id,
                'day_of_week' => 3,
                'start_time' => '13:30',
                'end_time' => '18:00',
                'quota' => 9,
                'is_active' => true,
            ])
            ->assertCreated()
            ->assertJsonPath('dashboard.analytics.activeSchedulesCount', 2);

        // Admin still cannot record clinical medical notes
        $this->actingAs($admin)
            ->postJson(route('dokter.consultations.store'), [
                'customer_name' => 'Test',
                'pet_name' => 'Mochi',
                'pet_type' => 'Kucing',
                'urgency' => 'PANTAU',
                'visit_type' => 'Janji Klinik',
                'complaint' => 'Batuk ringan',
            ])
            ->assertStatus(403);
    }
}
