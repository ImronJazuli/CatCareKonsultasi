<?php

namespace Tests\Feature;

use App\Models\ConsultationMessage;
use App\Models\DoctorConsultation;
use App\Models\Pet;
use App\Models\User;
use App\Services\ConsultationBackfillService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConsultationMessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_dokter_can_exchange_messages_on_consultation_with_strict_isolation(): void
    {
        $customerA = User::factory()->customer()->create(['name' => 'Pemilik A']);
        $customerB = User::factory()->customer()->create(['name' => 'Pemilik B']);
        $dokter = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);
        $admin = User::factory()->admin()->create();

        $pet = Pet::factory()->create([
            'user_id' => $customerA->id,
            'name' => 'Milo',
            'species' => 'Kucing',
        ]);

        // Customer creates consultation linked to pet
        $this->actingAs($customerA)->post(route('consultations.request'), [
            'pet_id' => $pet->id,
            'pet_name' => 'Milo',
            'pet_type' => 'Kucing',
            'urgency' => 'SEGERA',
            'complaint' => 'Milo muntah busa pagi ini.',
        ])->assertRedirect();

        $consultation = DoctorConsultation::query()->firstOrFail();
        $this->assertSame($pet->id, $consultation->pet_id);
        $this->assertNotNull($consultation->status_updated_at);
        $this->assertDatabaseHas('consultation_messages', [
            'consultation_id' => $consultation->id,
            'sender_role' => ConsultationMessage::SENDER_CUSTOMER,
            'message' => 'Milo muntah busa pagi ini.',
        ]);

        // Customer B cannot view or reply to Customer A's consultation
        $this->actingAs($customerB)->get(route('consultations.show', $consultation))->assertStatus(403);
        $this->actingAs($customerB)->post(route('consultations.messages.store', $consultation), [
            'message' => 'Pesan ilegal',
        ])->assertStatus(403);

        // Admin cannot reply clinically as Dokter
        $this->actingAs($admin)->postJson(route('dokter.consultations.messages.store', $consultation), [
            'message' => 'Balasan ilegal dari admin',
        ])->assertStatus(403);

        // Dokter replies via 2-way endpoint -> transitions status menunggu -> ditangani
        $docReply = $this->actingAs($dokter)->postJson(route('dokter.consultations.messages.store', $consultation), [
            'message' => 'Apakah Milo sudah minum air atau masih lesu?',
        ]);

        $docReply->assertCreated()
            ->assertJsonPath('consultation.status', DoctorConsultation::STATUS_DITANGANI);

        // Customer replies back
        $this->actingAs($customerA)->post(route('consultations.messages.store', $consultation), [
            'message' => 'Sudah mau minum sedikit, Dok.',
        ])->assertRedirect(route('consultations.show', $consultation));

        $this->assertSame(3, ConsultationMessage::where('consultation_id', $consultation->id)->count());

        // Customer views thread -> unread doctor message is marked read
        $this->actingAs($customerA)
            ->get(route('consultations.show', $consultation))
            ->assertOk()
            ->assertSee('Apakah Milo sudah minum air atau masih lesu?')
            ->assertSee('Sudah mau minum sedikit, Dok.');

        $this->assertNotNull(
            ConsultationMessage::where('consultation_id', $consultation->id)
                ->where('sender_role', ConsultationMessage::SENDER_DOKTER)
                ->firstOrFail()
                ->read_at
        );
    }

    public function test_consultation_backfill_links_pets_and_seeds_messages_idempotently(): void
    {
        $customer = User::factory()->customer()->create();
        $dokter = User::factory()->dokter()->create();

        $legacy = DoctorConsultation::create([
            'queue_code' => 'KSL-LEGACY-001',
            'customer_id' => $customer->id,
            'doctor_id' => $dokter->id,
            'customer_name' => $customer->name,
            'pet_name' => 'Snowball',
            'pet_type' => 'Kucing',
            'pet_age' => '1 tahun',
            'urgency' => DoctorConsultation::URGENCY_PANTAU,
            'status' => DoctorConsultation::STATUS_SELESAI,
            'visit_type' => 'Janji Klinik',
            'complaint' => 'Bulu sedikit kusam.',
            'doctor_notes' => 'Berikan nutrisi bulu dan sisir teratur.',
            'handled_at' => now()->subDay(),
        ]);

        $service = app(ConsultationBackfillService::class);
        $firstRun = $service->backfill();

        $this->assertSame(1, $firstRun['linked_pets']);
        $this->assertSame(2, $firstRun['seeded_messages']);
        $this->assertNotNull($legacy->fresh()->pet_id);
        $this->assertSame(2, ConsultationMessage::where('consultation_id', $legacy->id)->count());

        // Second run is strictly idempotent
        $secondRun = $service->backfill();
        $this->assertSame(0, $secondRun['linked_pets']);
        $this->assertSame(0, $secondRun['seeded_messages']);
    }
}
