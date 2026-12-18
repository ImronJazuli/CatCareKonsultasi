<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\RedirectResponse;

class KasirController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('admin.dashboard');
    }

    public function receipt(Transaction $transaction): RedirectResponse
    {
        return redirect()->route('admin.transactions.receipt', $transaction);
    }
}
