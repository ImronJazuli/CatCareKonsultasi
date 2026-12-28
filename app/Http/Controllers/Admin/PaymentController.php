<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AdminWorkspaceService;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $payments = Schema::hasTable('payments')
                ? Payment::query()->with(['reservation', 'customer', 'verifier'])->latest('id')->get()
                : collect();

            return response()->json([
                'payments' => $payments->map(fn (Payment $p) => $p->toWorkspaceArray())->values()->all(),
            ]);
        }

        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'payments',
            ]),
        ]);
    }

    public function verify(
        Request $request,
        Payment $payment,
        MidtransService $midtrans,
        AdminWorkspaceService $workspace,
    ): JsonResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in([Payment::STATUS_PAID, Payment::STATUS_FAILED, Payment::STATUS_EXPIRED, Payment::STATUS_CANCELLED])],
            'payment_channel' => ['nullable', 'string', 'max:40'],
            'verification_note' => ['nullable', 'string', 'max:255'],
        ]);

        $updated = $midtrans->applyPaymentStatus(
            $payment,
            $validated['status'],
            $validated['payment_channel'] ?? 'Manual Klinik',
            null,
            $request->user(),
            $validated['verification_note'] ?? 'Verifikasi manual oleh Admin',
        );

        $qrInfo = $updated->type === Payment::TYPE_DP && $updated->status === Payment::STATUS_PAID
            ? ' QR Code check-in Customer otomatis diterbitkan.'
            : '';

        return response()->json([
            'message' => "Pembayaran {$updated->payment_code} diperbarui ke status {$updated->statusLabel()}.{$qrInfo}",
            'payment' => $updated->toWorkspaceArray(),
            'dashboard' => $workspace->buildPayload($request->user(), ['initialTab' => 'payments']),
        ]);
    }
}
