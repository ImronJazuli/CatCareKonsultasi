<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifyWebhookSignature($payload)) {
            Log::warning('Midtrans webhook rejected due to invalid SHA-512 signature.', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json([
                'message' => 'Signature Midtrans tidak valid.',
            ], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $payment = Payment::query()->where('midtrans_order_id', $orderId)->first();

        if (! $payment) {
            return response()->json([
                'message' => 'Data pembayaran tidak ditemukan.',
            ], 404);
        }

        $mappedStatus = $midtrans->mapMidtransStatus(
            (string) ($payload['transaction_status'] ?? 'pending'),
            isset($payload['fraud_status']) ? (string) $payload['fraud_status'] : null,
        );

        $channel = isset($payload['payment_type']) ? strtoupper((string) $payload['payment_type']) : null;

        $updated = $midtrans->applyPaymentStatus(
            $payment,
            $mappedStatus,
            $channel,
            $payload,
        );

        return response()->json([
            'status' => 'ok',
            'payment_code' => $updated->payment_code,
            'payment_status' => $updated->status,
            'reservation_status' => $updated->reservation?->status,
            'qr_issued' => ! empty($updated->reservation?->qr_token),
        ]);
    }
}
