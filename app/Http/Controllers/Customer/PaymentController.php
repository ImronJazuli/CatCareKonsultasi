<?php

namespace App\Http\Controllers\Customer;

use App\Exceptions\MidtransServiceException;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Reservation;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function payDp(Request $request, Reservation $reservation, MidtransService $midtrans): JsonResponse|RedirectResponse
    {
        return $this->initiatePayment($request, $reservation, Payment::TYPE_DP, $midtrans);
    }

    public function payFinal(Request $request, Reservation $reservation, MidtransService $midtrans): JsonResponse|RedirectResponse
    {
        return $this->initiatePayment($request, $reservation, Payment::TYPE_PELUNASAN, $midtrans);
    }

    private function initiatePayment(
        Request $request,
        Reservation $reservation,
        string $type,
        MidtransService $midtrans,
    ): JsonResponse|RedirectResponse {
        $user = $request->user();
        abort_unless($user && $user->isCustomer() && $reservation->customer_id === $user->id, 403);

        if ($reservation->status === Reservation::STATUS_CANCELLED) {
            return $this->errorResponse($request, 'Reservasi sudah dibatalkan.', 422);
        }

        if ($type === Payment::TYPE_DP && $reservation->hasPaidDp()) {
            return $this->errorResponse($request, 'Pembayaran DP untuk reservasi ini sudah lunas.', 422);
        }

        if ($type === Payment::TYPE_PELUNASAN) {
            if (! $reservation->hasPaidDp()) {
                return $this->errorResponse($request, 'Selesaikan pembayaran DP terlebih dahulu sebelum pelunasan.', 422);
            }
            if ($reservation->remainingBalance() <= 0) {
                return $this->errorResponse($request, 'Tagihan konsultasi sudah lunas sepenuhnya.', 422);
            }
        }

        $amount = $type === Payment::TYPE_DP
            ? (int) $reservation->dp_amount
            : (int) $reservation->remainingBalance();

        $payment = $reservation->payments()
            ->where('type', $type)
            ->where('status', Payment::STATUS_PENDING)
            ->latest('id')
            ->first();

        if (! $payment) {
            $payment = Payment::create([
                'payment_code' => Payment::generatePaymentCode(),
                'reservation_id' => $reservation->id,
                'customer_id' => $user->id,
                'type' => $type,
                'amount' => $amount,
                'midtrans_order_id' => strtoupper($type).'-'.$reservation->reservation_code.'-'.random_int(100, 999),
                'status' => Payment::STATUS_PENDING,
                'status_updated_at' => now(),
            ]);
        } else {
            $payment->update([
                'amount' => $amount,
                'status_updated_at' => now(),
            ]);
        }

        try {
            $snap = $midtrans->createSnapTransaction($payment, $reservation, $user);

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Token pembayaran Midtrans siap digunakan.',
                    'payment' => $payment->fresh()->toWorkspaceArray(),
                    'snap_token' => $snap['snap_token'],
                    'redirect_url' => $snap['redirect_url'],
                    'client_key' => config('services.midtrans.client_key'),
                ]);
            }

            return back()
                ->with('success', 'Sesi pembayaran Midtrans siap. Klik "Buka Popup Midtrans Snap" atau lanjutkan melalui tautan pembayaran.')
                ->with('snap_token', $snap['snap_token'])
                ->with('snap_redirect_url', $snap['redirect_url']);
        } catch (MidtransServiceException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'payment' => $payment->fresh()->toWorkspaceArray(),
                    'manual_verification_ready' => true,
                ], 503);
            }

            return back()->with(
                'warning',
                "{$e->getMessage()} Tagihan {$payment->payment_code} tetap tercatat sebagai Menunggu Pembayaran agar dapat diverifikasi manual oleh Admin."
            );
        }
    }

    private function errorResponse(Request $request, string $message, int $status): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json(['message' => $message], $status);
        }

        return back()->with('error', $message);
    }
}
