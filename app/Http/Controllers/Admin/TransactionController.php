<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use App\Services\AdminWorkspaceService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'orders',
            ]),
        ]);
    }

    public function show(Request $request, Transaction $transaction, AdminWorkspaceService $workspace): View
    {
        return view('admin.workspace', [
            'bootstrapData' => $workspace->buildPayload($request->user(), [
                'initialTab' => 'orders',
                'initialOrderId' => $transaction->id,
            ]),
        ]);
    }

    public function receipt(Transaction $transaction): View
    {
        $transaction->load(['user', 'items']);

        return view('admin.transactions.receipt', [
            'transaction' => $transaction,
        ]);
    }
}
