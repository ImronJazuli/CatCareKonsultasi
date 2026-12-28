<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\DoctorConsultation;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DoctorWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dokter_is_redirected_from_dashboard_to_dokter_workspace(): void
    {
        $dokter = User::factory()->dokter()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($dokter)
            ->get('/dashboard')
            ->assertRedirect(route('dokter.index', absolute: false));

        $this->actingAs($dokter)
            ->get('/dokter')
            ->assertOk()
            ->assertSee('doctor-workspace-root');

        $this->actingAs($admin)
            ->get('/dokter')
            ->assertOk()
            ->assertSee('doctor-workspace-root');
    }

    public function test_dokter_can_access_doctor_routes_and_chat_but_is_forbidden_from_admin_and_kasir(): void
    {
        $dokter = User::factory()->dokter()->create();

        $this->actingAs($dokter)->get('/dokter/dashboard')->assertOk();
        $this->actingAs($dokter)->get('/dokter/antrian')->assertOk();
        $this->actingAs($dokter)->get('/dokter/skrining')->assertOk();
        $this->actingAs($dokter)->get('/dokter/jadwal')->assertOk();
        $this->actingAs($dokter)->getJson('/dokter/data')
            ->assertOk()
            ->assertJsonPath('user.role', User::ROLE_DOKTER)
            ->assertJsonPath('migrationReady', true);
        $this->actingAs($dokter)->get('/chat')->assertOk();

        // Dokter cannot access admin/kasir endpoints
        $this->actingAs($dokter)->get('/admin')->assertForbidden();
        $this->actingAs($dokter)->get('/admin/products')->assertForbidden();
        $this->actingAs($dokter)->postJson('/admin/products', [])->assertForbidden();
        $this->actingAs($dokter)->get('/admin/pos')->assertForbidden();
        $this->actingAs($dokter)->postJson('/admin/pos', [])->assertForbidden();
        $this->actingAs($dokter)->get('/kasir')->assertForbidden();
    }

    public function test_customer_and_non_dokter_cannot_access_dokter_endpoints(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $legacyKasir = User::factory()->create(['role' => 'kasir']);

        foreach ([$customer, $legacyKasir] as $user) {
            $this->actingAs($user)->get('/dokter')->assertForbidden();
            $this->actingAs($user)->getJson('/dokter/data')->assertForbidden();
            $this->actingAs($user)->postJson('/dokter/consultations', [])->assertForbidden();
            $this->actingAs($user)->patchJson('/dokter/profile', [])->assertForbidden();
        }
    }

    public function test_dokter_can_review_customer_ai_screenings_with_urgency_levels(): void
    {
        $dokter = User::factory()->dokter()->create();
        $customer = User::factory()->create(['name' => 'Rina Pemilik Kucing', 'role' => User::ROLE_CUSTOMER]);

        ChatMessage::create([
            'user_id' => $customer->id,
            'role' => ChatMessage::ROLE_USER,
            'content' => 'Kucing saya Mochi kejang dan muntah kuning 4 kali.',
        ]);
        ChatMessage::create([
            'user_id' => $customer->id,
            'role' => ChatMessage::ROLE_MODEL,
            'content' => "Segera bawa ke UGD dokter hewan terdekat.\n\nTingkat urgensi: DARURAT",
        ]);

        $this->actingAs($dokter)
            ->getJson('/dokter/data')
            ->assertOk()
            ->assertJsonPath('analytics.screeningsCount', 1)
            ->assertJsonPath('analytics.highPriorityScreeningsCount', 1)
            ->assertJsonPath('screenings.0.customerName', 'Rina Pemilik Kucing')
            ->assertJsonPath('screenings.0.latestUrgency', 'DARURAT');
    }

    public function test_dokter_can_create_consultation_update_notes_and_recommend_product(): void
    {
        $dokter = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);
        $product = Product::factory()->create(['name' => 'Nutri-Plus Gel 50g', 'price' => 115000, 'stock' => 6]);

        $createRes = $this->actingAs($dokter)->postJson('/dokter/consultations', [
            'customer_name' => 'Dina',
            'pet_name' => 'Boba',
            'pet_type' => 'Kucing',
            'pet_age' => '1 tahun',
            'urgency' => 'SEGERA',
            'visit_type' => 'Skrining AI',
            'complaint' => 'Nafsu makan turun dan bulu mulai rontok.',
        ]);

        $createRes->assertCreated()
            ->assertJsonPath('consultation.petName', 'Boba')
            ->assertJsonPath('consultation.urgency', 'SEGERA')
            ->assertJsonPath('consultation.status', 'menunggu')
            ->assertJsonPath('dashboard.analytics.waitingCount', 1);

        $consultation = DoctorConsultation::firstOrFail();

        $updateRes = $this->actingAs($dokter)->patchJson("/dokter/consultations/{$consultation->id}", [
            'status' => 'selesai',
            'urgency' => 'PANTAU',
            'doctor_id' => $dokter->id,
            'doctor_notes' => 'Tidak ada demam, dehidrasi ringan.',
            'action_plan' => 'Berikan pakan lembut hangat selama 3 hari.',
            'recommended_product_id' => $product->id,
            'recommended_dosage' => '1 sendok teh per hari',
        ]);

        $updateRes->assertOk()
            ->assertJsonPath('consultation.status', 'selesai')
            ->assertJsonPath('consultation.urgency', 'PANTAU')
            ->assertJsonPath('consultation.recommendedProductName', 'Nutri-Plus Gel 50g')
            ->assertJsonPath('dashboard.analytics.completedCount', 1)
            ->assertJsonPath('dashboard.analytics.waitingCount', 0);

        $this->assertNotNull($consultation->fresh()->handled_at);
    }

    public function test_dokter_can_update_profile_and_schedule_authorization_holds(): void
    {
        $dokter1 = User::factory()->dokter()->create(['email' => 'dr1@catcare.test']);
        $dokter2 = User::factory()->dokter()->create(['email' => 'dr2@catcare.test']);
        $admin = User::factory()->admin()->create();

        $this->actingAs($dokter1)
            ->patchJson('/dokter/profile', [
                'name' => 'drh. Nadia Edit',
                'email' => 'dr1@catcare.test',
                'role' => User::ROLE_ADMIN,
                'title' => 'Kepala Poli Kucing',
                'sip_number' => 'SIP-999',
                'specialization' => 'Nutrisi & Kucing',
                'practice_days' => 'Senin – Jumat',
                'practice_hours' => '08:00 – 16:00 WIB',
                'room_name' => 'Poli Utama',
                'is_available' => false,
                'bio' => 'Berpengalaman menangani kasus klinis kucing.',
            ])
            ->assertOk()
            ->assertJsonPath('user.role', User::ROLE_DOKTER)
            ->assertJsonPath('user.profile.roomName', config('catcare.clinic_room_name'))
            ->assertJsonPath('user.profile.isAvailable', false);

        $this->assertSame(User::ROLE_DOKTER, $dokter1->fresh()->role);

        // Dokter cannot modify another doctor's schedule, but admin can
        $this->actingAs($dokter1)
            ->patchJson("/dokter/schedules/{$dokter2->id}", ['is_available' => false])
            ->assertForbidden();

        $this->actingAs($admin)
            ->patchJson("/dokter/schedules/{$dokter2->id}", [
                'is_available' => false,
                'room_name' => 'Poli Bedah 3',
            ])
            ->assertOk();

        $this->assertSame(config('catcare.clinic_room_name'), $dokter2->fresh()->doctorProfile->room_name);
    }

    public function test_customer_can_request_consultation_and_see_it_on_dashboard(): void
    {
        $customer = User::factory()->create(['name' => 'Andi Owner', 'role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->post('/consultations', [
                'pet_name' => 'Lilo',
                'pet_type' => 'Anjing',
                'pet_age' => '3 tahun',
                'urgency' => 'SEGERA',
                'complaint' => 'Gatal di sekitar telinga kiri.',
            ])
            ->assertRedirect();

        $consultation = DoctorConsultation::where('customer_id', $customer->id)->firstOrFail();
        $this->assertSame('Lilo', $consultation->pet_name);
        $this->assertSame(DoctorConsultation::STATUS_MENUNGGU, $consultation->status);

        $this->actingAs($customer)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee($consultation->queue_code)
            ->assertSee('Lilo');
    }

    public function test_admin_cannot_record_or_modify_clinical_medical_notes(): void
    {
        $admin = User::factory()->admin()->create();
        $dokter = User::factory()->dokter()->create();

        $this->actingAs($admin)
            ->getJson('/dokter/data')
            ->assertOk()
            ->assertJsonPath('user.canRecordMedicalNotes', false)
            ->assertJsonPath('urls.consultationsStore', null);

        $this->actingAs($admin)
            ->postJson('/dokter/consultations', [
                'customer_name' => 'Budi',
                'pet_name' => 'Milo',
                'pet_type' => 'Kucing',
                'urgency' => 'PANTAU',
                'visit_type' => 'Janji Klinik',
                'complaint' => 'Batuk ringan.',
            ])
            ->assertForbidden();

        $consultation = DoctorConsultation::create([
            'queue_code' => DoctorConsultation::generateQueueCode(),
            'customer_name' => 'Budi',
            'doctor_id' => $dokter->id,
            'pet_name' => 'Milo',
            'pet_type' => 'Kucing',
            'urgency' => 'PANTAU',
            'status' => DoctorConsultation::STATUS_MENUNGGU,
            'visit_type' => 'Janji Klinik',
            'complaint' => 'Batuk ringan.',
        ]);

        $this->actingAs($admin)
            ->patchJson("/dokter/consultations/{$consultation->id}", [
                'status' => DoctorConsultation::STATUS_DITANGANI,
                'doctor_notes' => 'Admin mencoba isi rekam medis.',
            ])
            ->assertForbidden();
    }
}
