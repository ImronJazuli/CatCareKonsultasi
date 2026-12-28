<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NotificationLog;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\StockMovement;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'reports',
            ]),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        abort_unless($request->user()?->isAdmin(), 403);

        $type = (string) $request->query('type', 'reservations');
        $filename = "catcare-{$type}-".now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($type): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }
            fwrite($handle, "\xEF\xBB\xBF");

            if ($type === 'payments' && Schema::hasTable('payments')) {
                fputcsv($handle, ['Kode Pembayaran', 'Kode Reservasi', 'Customer', 'Jenis', 'Nominal', 'Kanal', 'Status', 'Waktu Bayar', 'Verifikator']);
                Payment::query()->with(['reservation', 'customer', 'verifier'])->orderBy('id')->chunk(200, function ($rows) use ($handle): void {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->payment_code,
                            $row->reservation?->reservation_code ?? '-',
                            $row->customer?->name ?? '-',
                            $row->typeLabel(),
                            $row->amount,
                            $row->payment_channel ?? '-',
                            $row->statusLabel(),
                            $row->paid_at?->format('Y-m-d H:i') ?? '-',
                            $row->verifier?->name ?? '-',
                        ]);
                    }
                });
            } elseif ($type === 'stock_movements' && Schema::hasTable('stock_movements')) {
                fputcsv($handle, ['ID', 'Produk', 'SKU', 'Tipe', 'Jumlah', 'Stok Sebelum', 'Stok Sesudah', 'Petugas', 'Catatan', 'Waktu']);
                StockMovement::query()->with(['product', 'user'])->orderBy('id')->chunk(200, function ($rows) use ($handle): void {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->product?->name ?? '-',
                            $row->product?->sku ?? '-',
                            $row->typeLabel(),
                            $row->quantity,
                            $row->stock_before,
                            $row->stock_after,
                            $row->user?->name ?? 'Sistem',
                            $row->notes ?? '-',
                            $row->created_at?->format('Y-m-d H:i') ?? '-',
                        ]);
                    }
                });
            } elseif ($type === 'notification_logs' && Schema::hasTable('notification_logs')) {
                fputcsv($handle, ['ID', 'Penerima Email', 'Event', 'Subjek', 'Status', 'Waktu Kirim']);
                NotificationLog::query()->orderBy('id')->chunk(200, function ($rows) use ($handle): void {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->recipient_email,
                            $row->event_type,
                            $row->subject,
                            $row->status,
                            ($row->sent_at ?? $row->created_at)?->format('Y-m-d H:i') ?? '-',
                        ]);
                    }
                });
            } elseif (Schema::hasTable('reservations')) {
                fputcsv($handle, ['Kode Reservasi', 'Customer', 'Hewan', 'Dokter', 'Jadwal', 'Status', 'DP', 'Total Biaya', 'Check-In']);
                Reservation::query()->with(['customer', 'pet', 'doctor'])->orderBy('id')->chunk(200, function ($rows) use ($handle): void {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->reservation_code,
                            $row->customer?->name ?? '-',
                            ($row->pet?->name ?? '-').' ('.($row->pet?->species ?? '-').')',
                            $row->doctor?->name ?? '-',
                            $row->scheduled_at?->format('Y-m-d H:i') ?? '-',
                            $row->statusLabel(),
                            $row->dp_amount,
                            $row->total_fee,
                            $row->attended_at?->format('Y-m-d H:i') ?? '-',
                        ]);
                    }
                });
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
