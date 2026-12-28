<?php

namespace App\Services;

use App\Exceptions\MidtransServiceException;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class MidtransService
{
    public function isConfigured(): bool
    {
        return trim((string) config('services.midtrans.server_key')) !== '';
    }

    public function snapUrl(): string
    {
        return config('services.midtrans.is_production', false)
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function snapJsUrl(): string
    {
        return config('services.midtrans.is_production', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Request a Snap token from Midtrans API for a pending payment.
     *
     * @return array{snap_token: string, redirect_url: ?string}
     *
     * @throws MidtransServiceException
     */
    public function createSnapTransaction(Payment $payment, Reservation $reservation, User $customer): array
    {
        $serverKey = trim((string) config('services.midtrans.server_key'));

        if ($serverKey === '') {
            Log::warning('Midtrans Snap requested while MIDTRANS_SERVER_KEY is empty.', [
                'payment_id' => $payment->id,
                'reservation_code' => $reservation->reservation_code,
            ]);

            throw new MidtransServiceException(
                'Kredensial Midtrans Sandbox (MIDTRANS_SERVER_KEY) belum dikonfigurasi di server. Gunakan verifikasi pembayaran manual Admin bila webhook/Snap belum tersedia.'
            );
        }

        if (! $payment->midtrans_order_id) {
            $payment->midtrans_order_id = $payment->payment_code.'-'.strtoupper(Str::random(4));
            $payment->save();
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => (int) $payment->amount,
            ],
            'customer_details' => [
                'first_name' => $customer->name,
                'email' => $customer->email,
                'phone' => $customer->phone ?: '081200000000',
            ],
            'item_details' => [
                [
                    'id' => strtoupper($payment->type).'-'.$reservation->id,
                    'price' => (int) $payment->amount,
                    'quantity' => 1,
                    'name' => $payment->type === Payment::TYPE_DP
                        ? "DP Reservasi {$reservation->reservation_code}"
                        : "Pelunasan Konsultasi {$reservation->reservation_code}",
                ],
            ],
            'callbacks' => [
                'finish' => route('reservations.show', $reservation),
            ],
        ];

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(20)
                ->post($this->snapUrl(), $payload);
        } catch (ConnectionException $e) {
            Log::warning('Midtrans Snap connection timeout.', ['exception' => class_basename($e)]);
            throw new MidtransServiceException('Koneksi ke Midtrans terputus. Silakan coba lagi atau gunakan verifikasi manual Admin.');
        } catch (Throwable $e) {
            Log::warning('Midtrans Snap transport failure.', ['exception' => class_basename($e)]);
            throw new MidtransServiceException('Gagal menghubungi gateway pembayaran Midtrans.');
        }

        if ($response->failed()) {
            Log::warning('Midtrans Snap returned non-success status.', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            throw new MidtransServiceException('Gateway Midtrans menolak pembuatan token transaksi. Periksa konfigurasi atau gunakan verifikasi manual Admin.');
        }

        $token = (string) $response->json('token', '');
        $redirectUrl = $response->json('redirect_url');

        if ($token === '') {
            throw new MidtransServiceException('Respons Midtrans tidak menyertakan Snap token.');
        }

        $payment->update([
            'snap_token' => $token,
            'snap_redirect_url' => is_string($redirectUrl) ? $redirectUrl : null,
            'gateway_payload' => $response->json(),
            'status_updated_at' => now(),
        ]);

        return [
            'snap_token' => $token,
            'redirect_url' => $payment->snap_redirect_url,
        ];
    }

    /**
     * Validate Midtrans HTTP notification SHA-512 signature.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyWebhookSignature(array $payload): bool
    {
        $serverKey = trim((string) config('services.midtrans.server_key'));
        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function mapMidtransStatus(string $transactionStatus, ?string $fraudStatus = null): string
    {
        $status = strtolower(trim($transactionStatus));
        $fraud = strtolower(trim((string) $fraudStatus));

        return match ($status) {
            'settlement' => Payment::STATUS_PAID,
            'capture' => $fraud === 'challenge' ? Payment::STATUS_PENDING : Payment::STATUS_PAID,
            'pending' => Payment::STATUS_PENDING,
            'expire' => Payment::STATUS_EXPIRED,
            'cancel' => Payment::STATUS_CANCELLED,
            'deny' => Payment::STATUS_FAILED,
            default => Payment::STATUS_PENDING,
        };
    }

    /**
     * Atomically apply a verified payment status change and issue the check-in QR
     * token strictly when DP payment transitions to paid.
     *
     * @param  array<string, mixed>|null  $gatewayPayload
     */
    public function applyPaymentStatus(
        Payment $payment,
        string $newStatus,
        ?string $channel = null,
        ?array $gatewayPayload = null,
        ?User $verifier = null,
        ?string $verificationNote = null,
    ): Payment {
        $wasPaid = $payment->status === Payment::STATUS_PAID;

        $updatedPayment = DB::transaction(function () use ($payment, $newStatus, $channel, $gatewayPayload, $verifier, $verificationNote): Payment {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);
            /** @var Reservation $reservation */
            $reservation = Reservation::query()->lockForUpdate()->findOrFail($lockedPayment->reservation_id);

            $now = now();
            $lockedPayment->status = $newStatus;
            $lockedPayment->status_updated_at = $now;

            if ($channel !== null && trim($channel) !== '') {
                $lockedPayment->payment_channel = trim($channel);
            }

            if ($gatewayPayload !== null) {
                $lockedPayment->gateway_payload = $gatewayPayload;
            }

            if ($verifier !== null) {
                $lockedPayment->verified_by = $verifier->id;
                $lockedPayment->verified_at = $now;
                $lockedPayment->verification_note = filled($verificationNote) ? trim($verificationNote) : $lockedPayment->verification_note;
            } elseif (filled($verificationNote)) {
                $lockedPayment->verification_note = trim($verificationNote);
            }

            if ($newStatus === Payment::STATUS_PAID) {
                $lockedPayment->paid_at ??= $now;

                if ($lockedPayment->type === Payment::TYPE_DP) {
                    $reservation->dp_paid_at ??= $now;
                    $reservation->confirmed_at ??= $now;

                    // Aturan TA: QR Code diterbitkan HANYA setelah DP terbayar.
                    if (empty($reservation->qr_token)) {
                        $reservation->qr_token = 'CCQR-'.strtoupper(Str::random(16));
                        $reservation->qr_issued_at = $now;
                    }

                    if ($reservation->status === Reservation::STATUS_PENDING_DP) {
                        $reservation->status = Reservation::STATUS_CONFIRMED;
                    }
                }

                $reservation->status_updated_at = $now;
                $reservation->save();
            } elseif ($newStatus === Payment::STATUS_EXPIRED) {
                $lockedPayment->expired_at ??= $now;
            }

            $lockedPayment->save();

            return $lockedPayment->fresh(['reservation', 'verifier', 'customer']);
        });

        if (! $wasPaid && $updatedPayment->status === Payment::STATUS_PAID) {
            app(NotificationDispatchService::class)->notifyPaymentPaid($updatedPayment);
        }

        return $updatedPayment;
    }
}
