<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReservationPaymentQrTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_creates_reservation_qr_locked_before_dp_then_issued_via_midtrans_webhook(): void
    {
        config([
            'services.midtrans.server_key' => 'SB-Mid-server-TESTKEY',
            'services.midtrans.client_key' => 'SB-Mid-client-TESTKEY',
            'services.midtrans.is_production' => false,
            'catcare.dp_amount' => 50000,
            'catcare.dp_percentage' => null,
            'catcare.default_consultation_fee' => 150000,
        ]);

        $customer = User::factory()->customer()->create(['name' => 'Rina Customer']);
        $otherCustomer = User::factory()->customer()->create();
        $dokter = User::factory()->dokter()->create(['name' => 'drh. Nadia Putri']);

        $pet = Pet::factory()->create(['user_id' => $customer->id, 'name' => 'Mochi', 'species' => 'Kucing']);

        // Create active slot on next Monday (day_of_week = 1)
        $targetDate = now()->next(1)->startOfDay();
        $schedule = PracticeSchedule::create([
            'doctor_id' => $dokter->id,
            'day_of_week' => 1,
            'start_time' => '08:00:00',
            'end_time' => '13:00:00',
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => 2,
            'is_active' => true,
        ]);

        // Mismatched weekday rejected
        $wrongDay = $targetDate->copy()->addDay();
        $this->actingAs($customer)->post(route('reservations.store'), [
            'pet_id' => $pet->id,
            'schedule_id' => $schedule->id,
            'scheduled_date' => $wrongDay->toDateString(),
        ])->assertSessionHasErrors(['scheduled_date']);

        // Valid Monday booking succeeds -> pending_dp, qr_token NULL
        $this->actingAs($customer)->post(route('reservations.store'), [
            'pet_id' => $pet->id,
            'schedule_id' => $schedule->id,
            'scheduled_date' => $targetDate->toDateString(),
            'complaint_summary' => 'Mochi kurang nafsu makan.',
        ])->assertRedirect();

        $reservation = Reservation::query()->firstOrFail();
        $this->assertSame(Reservation::STATUS_PENDING_DP, $reservation->status);
        $this->assertSame(50000, $reservation->dp_amount);
        $this->assertNull($reservation->qr_token);

        // QR endpoint STRICTLY returns 403 before DP paid!
        $this->actingAs($customer)->get(route('reservations.qr', $reservation))->assertStatus(403);

        // Initiate Midtrans Snap payment
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-12345',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-12345',
            ], 201),
        ]);

        $this->actingAs($customer)
            ->postJson(route('reservations.pay-dp', $reservation))
            ->assertOk()
            ->assertJsonPath('snap_token', 'snap-token-12345');

        $dpPayment = $reservation->payments()->where('type', Payment::TYPE_DP)->firstOrFail();
        $this->assertSame('snap-token-12345', $dpPayment->snap_token);

        // Invalid signature webhook rejected (403)
        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $dpPayment->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'tampered-signature',
        ])->assertStatus(403);

        $this->assertNull($reservation->fresh()->qr_token);

        // Valid SHA-512 signature webhook transitions DP to paid & issues QR code!
        $signature = hash('sha512', $dpPayment->midtrans_order_id.'20050000.00SB-Mid-server-TESTKEY');

        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $dpPayment->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '50000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $signature,
        ])->assertOk()
            ->assertJsonPath('payment_status', Payment::STATUS_PAID)
            ->assertJsonPath('reservation_status', Reservation::STATUS_CONFIRMED)
            ->assertJsonPath('qr_issued', true);

        $reservation->refresh();
        $this->assertNotNull($reservation->qr_token);
        $this->assertNotNull($reservation->dp_paid_at);

        // QR endpoint now renders valid SVG for owner, while other customer stays 403!
        $qrRes = $this->actingAs($customer)->get(route('reservations.qr', $reservation));
        $qrRes->assertOk();
        $this->assertStringContainsString('<svg', (string) $qrRes->getContent());

        $this->actingAs($otherCustomer)->get(route('reservations.qr', $reservation))->assertStatus(403);
    }

    public function test_admin_can_manually_verify_payment_scan_qr_once_and_complete_pelunasan(): void
    {
        $customer = User::factory()->customer()->create();
        $admin = User::factory()->admin()->create(['name' => 'Admin Klinik']);
        $dokter = User::factory()->dokter()->create();
        $pet = Pet::factory()->create(['user_id' => $customer->id, 'name' => 'Bruno', 'species' => 'Anjing']);

        $schedule = PracticeSchedule::create([
            'doctor_id' => $dokter->id,
            'day_of_week' => 3,
            'start_time' => '08:00:00',
            'end_time' => '13:00:00',
            'room_name' => PracticeSchedule::singleRoomName(),
            'quota' => 5,
            'is_active' => true,
        ]);

        $reservation = Reservation::create([
            'reservation_code' => 'RSV-MAN-01',
            'customer_id' => $customer->id,
            'pet_id' => $pet->id,
            'doctor_id' => $dokter->id,
            'schedule_id' => $schedule->id,
            'scheduled_at' => now()->next(3)->setTime(9, 0),
            'status' => Reservation::STATUS_PENDING_DP,
            'dp_amount' => 50000,
            'total_fee' => 150000,
            'status_updated_at' => now(),
        ]);

        $dpPayment = Payment::create([
            'payment_code' => 'PAY-MAN-DP01',
            'reservation_id' => $reservation->id,
            'customer_id' => $customer->id,
            'type' => Payment::TYPE_DP,
            'amount' => 50000,
            'midtrans_order_id' => 'DP-RSV-MAN-01',
            'status' => Payment::STATUS_PENDING,
            'status_updated_at' => now(),
        ]);

        // Non-admin cannot verify or scan QR
        $this->actingAs($customer)->patchJson(route('admin.payments.verify', $dpPayment), ['status' => 'paid'])->assertStatus(403);
        $this->actingAs($dokter)->postJson(route('admin.reservations.scan-qr'), ['qr_token' => 'ANY'])->assertStatus(403);

        // Admin manually verifies DP -> QR issued automatically!
        $verifyRes = $this->actingAs($admin)->patchJson(route('admin.payments.verify', $dpPayment), [
            'status' => Payment::STATUS_PAID,
            'payment_channel' => 'Transfer Bank Manual',
            'verification_note' => 'Bukti transfer diverifikasi admin.',
        ]);

        $verifyRes->assertOk()
            ->assertJsonPath('payment.status', Payment::STATUS_PAID)
            ->assertJsonPath('payment.verifiedByName', 'Admin Klinik');

        $reservation->refresh();
        $this->assertSame(Reservation::STATUS_CONFIRMED, $reservation->status);
        $this->assertNotNull($reservation->qr_token);

        // Admin scans QR token -> sets attended_at & checked_in
        $scanRes = $this->actingAs($admin)->postJson(route('admin.reservations.scan-qr'), [
            'qr_token' => $reservation->qr_token,
        ]);

        $scanRes->assertOk()
            ->assertJsonPath('reservation.status', Reservation::STATUS_CHECKED_IN);

        $this->assertNotNull($reservation->fresh()->attended_at);

        // Duplicate scan rejected cleanly
        $this->actingAs($admin)
            ->postJson(route('admin.reservations.scan-qr'), ['qr_token' => $reservation->qr_token])
            ->assertStatus(422);

        // Customer initiates pelunasan for remaining balance (100000) & admin verifies manually
        config(['services.midtrans.server_key' => '']); // simulate offline Snap fallback -> pending created
        $this->actingAs($customer)->postJson(route('reservations.pay-final', $reservation))->assertStatus(503);

        $finalPayment = $reservation->fresh()->payments()->where('type', Payment::TYPE_PELUNASAN)->firstOrFail();
        $this->assertSame(100000, $finalPayment->amount);

        $this->actingAs($admin)->patchJson(route('admin.payments.verify', $finalPayment), [
            'status' => Payment::STATUS_PAID,
            'payment_channel' => 'Tunai Klinik',
        ])->assertOk();

        $this->assertTrue($reservation->fresh()->hasPaidPelunasan());
        $this->assertSame(0, $reservation->fresh()->remainingBalance());
    }
}
