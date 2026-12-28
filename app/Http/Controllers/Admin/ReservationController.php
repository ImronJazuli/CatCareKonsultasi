<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View|JsonResponse
    {
        if ($request->expectsJson()) {
            $reservations = Schema::hasTable('reservations')
                ? Reservation::query()->with(['customer', 'pet', 'doctor', 'payments'])->latest('id')->get()
                : collect();

            return response()->json([
                'reservations' => $reservations->map(fn (Reservation $r) => $r->toWorkspaceArray())->values()->all(),
            ]);
        }

        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'reservations',
            ]),
        ]);
    }

    public function updateStatus(
        Request $request,
        Reservation $reservation,
        AdminWorkspaceService $workspace,
    ): JsonResponse {
        abort_unless($request->user()?->isAdmin(), 403);

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Reservation::STATUSES)],
        ]);

        $newStatus = $validated['status'];
        if (in_array($newStatus, [Reservation::STATUS_CONFIRMED, Reservation::STATUS_CHECKED_IN, Reservation::STATUS_IN_PROGRESS], true) && ! $reservation->hasPaidDp()) {
            return response()->json([
                'message' => 'Pembayaran DP wajib berstatus Lunas sebelum konfirmasi atau check-in.',
            ], 422);
        }

        $now = now();
        $reservation->status = $newStatus;
        $reservation->status_updated_at = $now;

        if ($newStatus === Reservation::STATUS_CONFIRMED) {
            $reservation->confirmed_at ??= $now;
        } elseif ($newStatus === Reservation::STATUS_CHECKED_IN) {
            $reservation->attended_at ??= $now;
        } elseif ($newStatus === Reservation::STATUS_COMPLETED) {
            $reservation->completed_at ??= $now;
        } elseif ($newStatus === Reservation::STATUS_CANCELLED) {
            $reservation->cancelled_at ??= $now;
        }

        $reservation->save();

        return response()->json([
            'message' => "Status reservasi {$reservation->reservation_code} diperbarui menjadi {$reservation->statusLabel()}.",
            'reservation' => $reservation->fresh(['customer', 'pet', 'doctor', 'payments'])->toWorkspaceArray(),
            'dashboard' => $workspace->buildPayload($request->user(), ['initialTab' => 'reservations']),
        ]);
    }

    public function scanQr(Request $request, AdminWorkspaceService $workspace): JsonResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        if (! Schema::hasTable('reservations')) {
            return response()->json(['message' => 'Tabel reservasi belum dimigrasi.'], 503);
        }

        $validated = $request->validate([
            'qr_token' => ['required', 'string', 'max:120'],
        ], [
            'qr_token.required' => 'Masukkan atau pindai kode token QR reservasi.',
        ]);

        $token = trim($validated['qr_token']);

        return DB::transaction(function () use ($request, $token, $workspace): JsonResponse {
            /** @var Reservation|null $reservation */
            $reservation = Reservation::query()
                ->with(['customer', 'pet', 'doctor', 'payments'])
                ->where('qr_token', $token)
                ->lockForUpdate()
                ->first();

            if (! $reservation) {
                return response()->json([
                    'message' => "Token QR \"{$token}\" tidak ditemukan atau tidak valid.",
                ], 404);
            }

            if ($reservation->status === Reservation::STATUS_CANCELLED) {
                return response()->json([
                    'message' => "Reservasi {$reservation->reservation_code} sudah dibatalkan.",
                ], 422);
            }

            if (! $reservation->hasPaidDp()) {
                return response()->json([
                    'message' => "Pembayaran DP untuk {$reservation->reservation_code} belum lunas. Check-in ditolak.",
                ], 422);
            }

            if ($reservation->attended_at !== null) {
                return response()->json([
                    'message' => "Pasien {$reservation->pet?->name} ({$reservation->reservation_code}) sudah melakukan check-in pada {$reservation->attended_at->format('d M Y, H:i')}.",
                ], 422);
            }

            $now = now();
            $reservation->attended_at = $now;
            $reservation->status = Reservation::STATUS_CHECKED_IN;
            $reservation->status_updated_at = $now;
            $reservation->save();

            return response()->json([
                'message' => "Check-in berhasil: {$reservation->pet?->name} ({$reservation->reservation_code}) hadir pada {$now->format('H:i')} WIB.",
                'reservation' => $reservation->fresh(['customer', 'pet', 'doctor', 'payments'])->toWorkspaceArray(),
                'dashboard' => $workspace->buildPayload($request->user(), ['initialTab' => 'reservations']),
            ]);
        });
    }
}
