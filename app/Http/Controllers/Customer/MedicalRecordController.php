<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\MedicalRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class MedicalRecordController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $records = Schema::hasTable('medical_records')
            ? MedicalRecord::query()
                ->with(['pet', 'doctor', 'prescriptions', 'reservation'])
                ->whereHas('pet', fn ($q) => $q->where('user_id', $user->id))
                ->latest('id')
                ->paginate(10)
            : collect();

        return view('medical_records.index', [
            'records' => $records,
        ]);
    }

    public function show(Request $request, MedicalRecord $medicalRecord): View
    {
        $user = $request->user();
        $medicalRecord->load(['pet', 'doctor', 'prescriptions', 'reservation', 'consultation']);

        abort_unless(
            $user && $user->isCustomer() && $medicalRecord->pet && $medicalRecord->pet->user_id === $user->id,
            403
        );

        return view('medical_records.show', [
            'medicalRecord' => $medicalRecord,
        ]);
    }
}
