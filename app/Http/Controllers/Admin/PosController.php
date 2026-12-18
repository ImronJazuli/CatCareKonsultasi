<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTransactionRequest;
use App\Services\AdminWorkspaceService;
use App\Services\PosTransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PosController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'pos',
            ]),
        ]);
    }

    public function store(
        StoreTransactionRequest $request,
        PosTransactionService $posService,
        AdminWorkspaceService $workspace,
    ): JsonResponse|RedirectResponse {
        $transaction = $posService->createTransaction($request->user(), $request->validated());
        $transaction->load(['user', 'items']);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "Transaksi {$transaction->invoice_code} berhasil disimpan.",
                'transaction' => $workspace->formatOrder($transaction),
                'dashboard' => $workspace->buildPayload($request->user(), [
                    'initialTab' => 'pos',
                ]),
            ], 201);
        }

        return redirect()
            ->route('admin.transactions.receipt', $transaction)
            ->with('success', "Transaksi {$transaction->invoice_code} berhasil disimpan.");
    }
}
