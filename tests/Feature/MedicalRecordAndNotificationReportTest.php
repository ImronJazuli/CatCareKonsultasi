<?php

namespace Tests\Feature;

use App\Mail\CatCareEventMail;
use App\Models\MedicalRecord;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Prescription;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MedicalRecordAndNotificationReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_doctor_can_record_medical_record_and_prescriptions_without_touching_product_stock_and_sends_email_log(): void
    {
        Mail::fake();

        $customer = User::factory()->customer()->create(['name' => 'Rina Pemilik', 'email' => 'rina@example.test']);
        $otherCustomer = User::factory()->customer()->create();
        $dokter = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);
        $admin = User::factory()->admin()->create();

        $pet = Pet::factory()->create(['user_id' => $customer->id, 'name' => 'Mochi', 'species' => 'Kucing', 'weight_kg' => 3.5]);
        $product = Product::factory()->create(['name' => 'Snack Kucing', 'category' => 'Makanan', 'stock' => 20]);

        $schedule = PracticeSchedule::create([
            'doctor_id' => $dokter->id,
            'day_of_week' => 1,
            'start_time' => '08:00:00',
            'end_time' => '13:00:00',
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => 8,
            'is_active' => true,
        ]);

        $reservation = Reservation::create([
            'reservation_code' => 'RSV-RKM-01',
            'customer_id' => $customer->id,
            'pet_id' => $pet->id,
            'doctor_id' => $dokter->id,
            'schedule_id' => $schedule->id,
            'scheduled_at' => now()->next(1)->setTime(9, 0),
            'status' => Reservation::STATUS_CHECKED_IN,
            'dp_amount' => 50000,
            'total_fee' => 150000,
            'qr_token' => 'CCQR-RKM-01',
            'dp_paid_at' => now()->subHour(),
            'attended_at' => now(),
            'status_updated_at' => now(),
        ]);

        // Admin & Customer strictly forbidden from recording medical records
        $payload = [
            'pet_id' => $pet->id,
            'reservation_id' => $reservation->id,
            'examination_notes' => 'Suhu normal, mukosa pink, dehidrasi ringan.',
            'diagnosis' => 'Gastritis akut ringan',
            'treatment_action' => 'Rehidrasi oral dan diet lunak porsi kecil.',
            'weight_kg' => 3.65,
            'temperature_c' => 38.4,
            'prescriptions' => [
                [
                    'medicine_name' => 'Sucralfate Suspensi (Resep)',
                    'dosage' => '0.5 ml',
                    'frequency' => '2x sehari',
                    'duration' => '5 hari',
                    'instructions' => 'Berikan 30 menit sebelum makan.',
                ],
                [
                    'medicine_name' => 'Probiotik Kucing Sachet',
                    'dosage' => '1/2 sachet',
                    'frequency' => '1x sehari',
                    'duration' => '7 hari',
                ],
            ],
        ];

        $this->actingAs($admin)->postJson(route('dokter.medical-records.store'), $payload)->assertStatus(403);
        $this->actingAs($customer)->postJson(route('dokter.medical-records.store'), $payload)->assertStatus(403);

        // Dokter stores medical record & prescriptions -> completes reservation, updates weight, sends email & logs notification
        $res = $this->actingAs($dokter)->postJson(route('dokter.medical-records.store'), $payload);
        $res->assertCreated()
            ->assertJsonPath('medicalRecord.diagnosis', 'Gastritis akut ringan')
            ->assertJsonPath('medicalRecord.prescriptions.0.medicineName', 'Sucralfate Suspensi (Resep)');

        $record = MedicalRecord::query()->firstOrFail();
        $this->assertSame(2, Prescription::where('medical_record_id', $record->id)->count());
        $this->assertSame(3.65, (float) $pet->fresh()->weight_kg);
        $this->assertSame(Reservation::STATUS_COMPLETED, $reservation->fresh()->status);
        $this->assertNotNull($reservation->fresh()->completed_at);

        // Product stock MUST remain completely untouched (prescriptions != product stock)
        $this->assertSame(20, $product->fresh()->stock);

        Mail::assertSent(CatCareEventMail::class, fn ($mail) => $mail->hasTo('rina@example.test'));
        $this->assertDatabaseHas('notification_logs', [
            'user_id' => $customer->id,
            'recipient_email' => 'rina@example.test',
            'event_type' => 'medical_record_recorded',
            'status' => NotificationLog::STATUS_SENT,
        ]);

        // Customer owns record -> 200; other customer -> 403
        $this->actingAs($customer)
            ->get(route('medical-records.show', $record))
            ->assertOk()
            ->assertSee('Gastritis akut ringan')
            ->assertSee('Sucralfate Suspensi (Resep)');

        $this->actingAs($otherCustomer)
            ->get(route('medical-records.show', $record))
            ->assertStatus(403);
    }

    public function test_admin_can_view_unified_reports_and_export_csv_while_non_admin_forbidden(): void
    {
        $admin = User::factory()->admin()->create();
        $dokter = User::factory()->dokter()->create();
        $customer = User::factory()->customer()->create();

        $pet = Pet::factory()->create(['user_id' => $customer->id]);
        $rsv = Reservation::create([
            'reservation_code' => 'RSV-REP-01',
            'customer_id' => $customer->id,
            'pet_id' => $pet->id,
            'doctor_id' => $dokter->id,
            'scheduled_at' => now()->addDay(),
            'status' => Reservation::STATUS_CONFIRMED,
            'dp_amount' => 50000,
            'total_fee' => 150000,
            'qr_token' => 'CCQR-REP-01',
            'dp_paid_at' => now(),
            'status_updated_at' => now(),
        ]);

        Payment::create([
            'payment_code' => 'PAY-REP-01',
            'reservation_id' => $rsv->id,
            'customer_id' => $customer->id,
            'type' => Payment::TYPE_DP,
            'amount' => 50000,
            'status' => Payment::STATUS_PAID,
            'paid_at' => now(),
            'status_updated_at' => now(),
        ]);

        NotificationLog::create([
            'user_id' => $customer->id,
            'recipient_email' => $customer->email,
            'channel' => 'email',
            'event_type' => 'payment_dp_paid',
            'subject' => 'DP Lunas',
            'status' => NotificationLog::STATUS_SENT,
            'sent_at' => now(),
        ]);

        $this->actingAs($customer)->get(route('admin.reports.index'))->assertStatus(403);
        $this->actingAs($dokter)->get(route('admin.reports.export', ['type' => 'reservations']))->assertStatus(403);

        $this->actingAs($admin)->get(route('admin.reports.index'))->assertOk();

        $csvRes = $this->actingAs($admin)->get(route('admin.reports.export', ['type' => 'reservations']));
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        $this->assertStringContainsString('RSV-REP-01', $csvRes->streamedContent());

        $payCsv = $this->actingAs($admin)->get(route('admin.reports.export', ['type' => 'payments']));
        $payCsv->assertOk();
        $this->assertStringContainsString('PAY-REP-01', $payCsv->streamedContent());

        $logCsv = $this->actingAs($admin)->get(route('admin.reports.export', ['type' => 'notification_logs']));
        $logCsv->assertOk();
        $this->assertStringContainsString($customer->email, $logCsv->streamedContent());
    }
}
