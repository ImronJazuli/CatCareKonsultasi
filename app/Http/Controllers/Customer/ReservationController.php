<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\StoreReservationRequest;
use App\Models\DoctorConsultation;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Reservation;
use App\Services\MidtransService;
use App\Services\QrCodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request): View
    {
        $reservations = Schema::hasTable('reservations')
            ? Reservation::query()
                ->with(['pet', 'doctor', 'schedule', 'payments'])
                ->where('customer_id', $request->user()->id)
                ->latest('id')
                ->paginate(10)
            : collect();

        return view('reservations.index', [
            'reservations' => $reservations,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();

        $pets = Schema::hasTable('pets')
            ? $user->pets()->latest('id')->get()
            : collect();

        $schedules = Schema::hasTable('practice_schedules')
            ? PracticeSchedule::query()
                ->with('doctor')
                ->where('is_active', true)
                ->orderBy('day_of_week')
                ->orderBy('start_time')
                ->get()
            : collect();

        $selectedConsultation = null;
        if ($request->filled('consultation_id') && Schema::hasTable('doctor_consultations')) {
            $candidate = DoctorConsultation::query()->find((int) $request->query('consultation_id'));
            if ($candidate && $candidate->customer_id === $user->id) {
                $selectedConsultation = $candidate;
            }
        }

        // Compute the nearest upcoming calendar date for each day_of_week so the UI suggests valid dates immediately
        $nextDatesByDay = [];
        foreach (array_keys(PracticeSchedule::DAYS) as $dayNum) {
            $cursor = now()->startOfDay();
            for ($offset = 0; $offset < 14; $offset++) {
                if ((int) $cursor->dayOfWeekIso === $dayNum) {
                    $nextDatesByDay[$dayNum] = $cursor->toDateString();
                    break;
                }
                $cursor->addDay();
            }
        }

        return view('reservations.create', [
            'pets' => $pets,
            'schedules' => $schedules,
            'nextDatesByDay' => $nextDatesByDay,
            'selectedConsultation' => $selectedConsultation,
            'preselectedPetId' => $request->query('pet_id') ?? $selectedConsultation?->pet_id,
            'defaultTotalFee' => (int) config('catcare.default_consultation_fee', 150000),
            'defaultDpAmount' => Reservation::calculateDefaultDp(),
        ]);
    }

    public function store(StoreReservationRequest $request): RedirectResponse|JsonResponse
    {
        if (! Schema::hasTable('reservations')) {
            return back()->with('error', 'Tabel reservasi belum dimigrasi.');
        }

        $validated = $request->validated();
        $user = $request->user();
        $pet = Pet::query()->findOrFail((int) $validated['pet_id']);
        $schedule = PracticeSchedule::query()->with('doctor')->findOrFail((int) $validated['schedule_id']);

        $scheduledAt = Carbon::parse($validated['scheduled_date'].' '.$schedule->startTimeShort());
        $totalFee = (int) config('catcare.default_consultation_fee', 150000);
        $dpAmount = Reservation::calculateDefaultDp($totalFee);

        $consultationId = null;
        if (! empty($validated['consultation_id']) && Schema::hasTable('doctor_consultations')) {
            $cons = DoctorConsultation::query()->find((int) $validated['consultation_id']);
            if ($cons && $cons->customer_id === $user->id) {
                $consultationId = $cons->id;
            }
        }

        $reservation = Reservation::create([
            'reservation_code' => Reservation::generateReservationCode(),
            'customer_id' => $user->id,
            'pet_id' => $pet->id,
            'doctor_id' => $schedule->doctor_id,
            'schedule_id' => $schedule->id,
            'consultation_id' => $consultationId,
            'scheduled_at' => $scheduledAt,
            'complaint_summary' => $validated['complaint_summary'] ?? null,
            'status' => Reservation::STATUS_PENDING_DP,
            'dp_amount' => $dpAmount,
            'total_fee' => $totalFee,
            'qr_token' => null,
            'qr_issued_at' => null,
            'status_updated_at' => now(),
        ]);

        Payment::create([
            'payment_code' => Payment::generatePaymentCode(),
            'reservation_id' => $reservation->id,
            'customer_id' => $user->id,
            'type' => Payment::TYPE_DP,
            'amount' => $dpAmount,
            'midtrans_order_id' => 'DP-'.$reservation->reservation_code.'-'.random_int(100, 999),
            'status' => Payment::STATUS_PENDING,
            'status_updated_at' => now(),
        ]);

        app(\App\Services\NotificationDispatchService::class)->notifyReservationCreated($reservation->load(['customer', 'pet', 'doctor']));

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Reservasi {$reservation->reservation_code} dibuat. Selesaikan pembayaran DP untuk menerbitkan QR Code check-in.",
                'reservation' => $reservation->fresh(['pet', 'doctor', 'schedule', 'payments'])->toWorkspaceArray(),
            ], 201);
        }

        return redirect()
            ->route('reservations.show', $reservation)
            ->with('success', "Reservasi {$reservation->reservation_code} berhasil dibuat. Silakan bayar DP agar QR Code check-in diterbitkan.");
    }

    public function show(Request $request, Reservation $reservation, MidtransService $midtrans, QrCodeService $qrCode): View
    {
        abort_unless(
            $request->user()?->isCustomer() && $reservation->customer_id === $request->user()->id,
            403
        );

        $reservation->load(['pet', 'doctor', 'schedule', 'consultation', 'payments.verifier']);

        $dpPayment = $reservation->payments->where('type', Payment::TYPE_DP)->last();
        $finalPayment = $reservation->payments->where('type', Payment::TYPE_PELUNASAN)->last();

        $qrSvg = $reservation->canShowQr()
            ? $qrCode->renderSvg((string) $reservation->qr_token, false)
            : null;

        return view('reservations.show', [
            'reservation' => $reservation,
            'dpPayment' => $dpPayment,
            'finalPayment' => $finalPayment,
            'qrSvg' => $qrSvg,
            'midtransClientKey' => config('services.midtrans.client_key'),
            'midtransSnapJsUrl' => $midtrans->snapJsUrl(),
            'midtransConfigured' => $midtrans->isConfigured(),
        ]);
    }

    public function qr(Request $request, Reservation $reservation, QrCodeService $qrCode): Response
    {
        abort_unless(
            $request->user()?->isCustomer() && $reservation->customer_id === $request->user()->id,
            403
        );

        // Keamanan wajib TA: QR Code HANYA dapat diunduh/diakses bila DP sudah berstatus lunas.
        abort_unless($reservation->canShowQr(), 403, 'QR Code belum diterbitkan karena pembayaran DP belum lunas.');

        $svg = $qrCode->renderSvg((string) $reservation->qr_token, true);

        return response($svg, 200, [
            'Content-Type' => 'image/svg+xml; charset=utf-8',
            'Content-Disposition' => "inline; filename=\"qr-{$reservation->reservation_code}.svg\"",
        ]);
    }

    public function cancel(Request $request, Reservation $reservation): RedirectResponse
    {
        abort_unless(
            $request->user()?->isCustomer() && $reservation->customer_id === $request->user()->id,
            403
        );

        if (in_array($reservation->status, [Reservation::STATUS_COMPLETED, Reservation::STATUS_CHECKED_IN, Reservation::STATUS_IN_PROGRESS], true)) {
            return back()->with('error', 'Reservasi yang sudah check-in atau selesai tidak dapat dibatalkan.');
        }

        $reservation->update([
            'status' => Reservation::STATUS_CANCELLED,
            'cancelled_at' => now(),
            'status_updated_at' => now(),
        ]);

        return back()->with('success', "Reservasi {$reservation->reservation_code} telah dibatalkan.");
    }
}
