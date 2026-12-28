<?php

namespace App\Services;

use App\Mail\CatCareEventMail;
use App\Models\MedicalRecord;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Throwable;

class NotificationDispatchService
{
    /**
     * Send an email via Laravel Mail and record audit log into notification_logs.
     *
     * @param  array<int, array{label: string, value: string}>  $details
     */
    public function sendEmail(
        ?User $recipient,
        string $recipientEmail,
        string $eventType,
        string $subject,
        string $headline,
        string $bodyText,
        array $details = [],
        ?string $actionLabel = null,
        ?string $actionUrl = null,
        ?string $relatedType = null,
        ?int $relatedId = null,
    ): ?NotificationLog {
        $email = trim($recipientEmail);
        if ($email === '') {
            return null;
        }

        $name = $recipient?->name ?? 'Pelanggan BCR Petcare';
        $status = NotificationLog::STATUS_SENT;
        $errorMessage = null;

        try {
            Mail::to($email)->send(new CatCareEventMail(
                mailSubject: $subject,
                recipientName: $name,
                headline: $headline,
                bodyText: $bodyText,
                details: $details,
                actionLabel: $actionLabel,
                actionUrl: $actionUrl,
            ));
        } catch (Throwable $e) {
            $status = NotificationLog::STATUS_FAILED;
            $errorMessage = substr($e->getMessage(), 0, 1000);
            Log::warning('CatCare email dispatch failed.', [
                'event_type' => $eventType,
                'recipient_email' => $email,
                'error' => $errorMessage,
            ]);
        }

        if (! Schema::hasTable('notification_logs')) {
            return null;
        }

        return NotificationLog::create([
            'user_id' => $recipient?->id,
            'recipient_email' => $email,
            'channel' => 'email',
            'event_type' => $eventType,
            'subject' => substr($subject, 0, 191),
            'status' => $status,
            'error_message' => $errorMessage,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'sent_at' => $status === NotificationLog::STATUS_SENT ? now() : null,
        ]);
    }

    public function notifyReservationCreated(Reservation $reservation): void
    {
        $customer = $reservation->customer;
        if (! $customer || ! $customer->email) {
            return;
        }

        $this->sendEmail(
            recipient: $customer,
            recipientEmail: $customer->email,
            eventType: 'reservation_created',
            subject: "[BCR Petcare] Reservasi {$reservation->reservation_code} Dibuat",
            headline: 'Reservasi Kunjungan Klinik Tercatat',
            bodyText: 'Reservasi Anda sudah dibuat. Selesaikan pembayaran Uang Muka (DP) agar QR Code check-in otomatis diterbitkan.',
            details: [
                ['label' => 'Kode Reservasi', 'value' => $reservation->reservation_code],
                ['label' => 'Pasien', 'value' => ($reservation->pet?->name ?? '-').' ('.($reservation->pet?->species ?? '-').')'],
                ['label' => 'Dokter Hewan', 'value' => $reservation->doctor?->name ?? 'Dokter Klinik'],
                ['label' => 'Jadwal', 'value' => ($reservation->scheduled_at?->format('d M Y, H:i') ?? '-').' WIB'],
                ['label' => 'Nominal DP', 'value' => 'Rp '.number_format($reservation->dp_amount, 0, ',', '.')],
            ],
            actionLabel: 'Lihat Detail & Bayar DP',
            actionUrl: route('reservations.show', $reservation),
            relatedType: 'reservation',
            relatedId: $reservation->id,
        );
    }

    public function notifyPaymentPaid(Payment $payment): void
    {
        $customer = $payment->customer;
        $reservation = $payment->reservation;
        if (! $customer || ! $customer->email || ! $reservation) {
            return;
        }

        $isDp = $payment->type === Payment::TYPE_DP;
        $details = [
            ['label' => 'Kode Pembayaran', 'value' => $payment->payment_code],
            ['label' => 'Kode Reservasi', 'value' => $reservation->reservation_code],
            ['label' => 'Jenis Pembayaran', 'value' => $payment->typeLabel()],
            ['label' => 'Nominal', 'value' => 'Rp '.number_format($payment->amount, 0, ',', '.')],
        ];
        if ($isDp && $reservation->qr_token) {
            $details[] = ['label' => 'Token QR Check-In', 'value' => $reservation->qr_token];
        }

        $this->sendEmail(
            recipient: $customer,
            recipientEmail: $customer->email,
            eventType: $isDp ? 'payment_dp_paid' : 'payment_final_paid',
            subject: $isDp
                ? "[BCR Petcare] DP Lunas & QR Check-In Terbit ({$reservation->reservation_code})"
                : "[BCR Petcare] Pelunasan Selesai ({$reservation->reservation_code})",
            headline: $isDp
                ? 'Pembayaran DP Lunas — QR Code Check-In Siap'
                : 'Pelunasan Konsultasi Klinik Lunas',
            bodyText: $isDp
                ? 'Terima kasih, Uang Muka (DP) Anda telah terkonfirmasi. Tunjukkan QR Code check-in pada detail reservasi saat tiba di klinik.'
                : 'Terima kasih, seluruh biaya konsultasi pada reservasi ini telah lunas.',
            details: $details,
            actionLabel: $isDp ? 'Buka Kartu QR Check-In' : 'Lihat Detail Reservasi',
            actionUrl: route('reservations.show', $reservation),
            relatedType: 'payment',
            relatedId: $payment->id,
        );
    }

    public function notifyMedicalRecordReady(MedicalRecord $record): void
    {
        $record->loadMissing(['pet.owner', 'doctor', 'prescriptions']);
        $customer = $record->pet?->owner;
        if (! $customer || ! $customer->email) {
            return;
        }

        $this->sendEmail(
            recipient: $customer,
            recipientEmail: $customer->email,
            eventType: 'medical_record_recorded',
            subject: "[BCR Petcare] Rekam Medis {$record->record_code} Tersedia",
            headline: 'Rekam Medis & Resep Dokter Telah Dicatat',
            bodyText: 'Dokter hewan telah mencatat hasil pemeriksaan, diagnosis, tindakan, dan resep perawatan untuk hewan peliharaan Anda.',
            details: [
                ['label' => 'Kode Rekam Medis', 'value' => $record->record_code],
                ['label' => 'Pasien', 'value' => ($record->pet?->name ?? '-').' ('.($record->pet?->species ?? '-').')'],
                ['label' => 'Dokter Pemeriksa', 'value' => $record->doctor?->name ?? 'Dokter Hewan'],
                ['label' => 'Jumlah Item Resep', 'value' => $record->prescriptions->count().' item resep'],
            ],
            actionLabel: 'Lihat Rekam Medis & Resep',
            actionUrl: route('medical-records.show', $record),
            relatedType: 'medical_record',
            relatedId: $record->id,
        );
    }
}
