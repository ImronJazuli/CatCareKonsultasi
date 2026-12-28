<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\StoreMedicalRecordRequest;
use App\Models\DoctorConsultation;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\Prescription;
use App\Models\Reservation;
use App\Services\DoctorWorkspaceService;
use App\Services\NotificationDispatchService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MedicalRecordController extends Controller
{
    public function store(
        StoreMedicalRecordRequest $request,
        DoctorWorkspaceService $workspace,
        NotificationDispatchService $notifier,
    ): JsonResponse {
        $doctor = $request->user();
        abort_unless($doctor && $doctor->isDokter(), 403, 'Pencatatan rekam medis hanya dapat dilakukan oleh Dokter Hewan.');

        if (! Schema::hasTable('medical_records') || ! Schema::hasTable('prescriptions')) {
            return response()->json(['message' => 'Tabel rekam medis belum dimigrasi.'], 503);
        }

        $validated = $request->validated();

        $record = DB::transaction(function () use ($validated, $doctor): MedicalRecord {
            $now = now();
            $pet = Pet::query()->findOrFail((int) $validated['pet_id']);

            if (isset($validated['weight_kg']) && $validated['weight_kg'] !== null) {
                $pet->weight_kg = (float) $validated['weight_kg'];
                $pet->save();
            }

            $record = MedicalRecord::create([
                'record_code' => MedicalRecord::generateRecordCode(),
                'consultation_id' => $validated['consultation_id'] ?? null,
                'reservation_id' => $validated['reservation_id'] ?? null,
                'pet_id' => $pet->id,
                'doctor_id' => $doctor->id,
                'examination_notes' => trim((string) $validated['examination_notes']),
                'diagnosis' => trim((string) $validated['diagnosis']),
                'treatment_action' => trim((string) $validated['treatment_action']),
                'weight_kg' => $validated['weight_kg'] ?? null,
                'temperature_c' => $validated['temperature_c'] ?? null,
                'recorded_at' => $now,
            ]);

            foreach ($validated['prescriptions'] ?? [] as $item) {
                $medName = trim((string) ($item['medicine_name'] ?? ''));
                $dosage = trim((string) ($item['dosage'] ?? ''));
                if ($medName === '' || $dosage === '') {
                    continue;
                }

                // Obat hanya sebagai resep — TIDAK mengurangi stok tabel products
                Prescription::create([
                    'medical_record_id' => $record->id,
                    'medicine_name' => $medName,
                    'dosage' => $dosage,
                    'frequency' => filled($item['frequency'] ?? null) ? trim((string) $item['frequency']) : null,
                    'duration' => filled($item['duration'] ?? null) ? trim((string) $item['duration']) : null,
                    'instructions' => filled($item['instructions'] ?? null) ? trim((string) $item['instructions']) : null,
                ]);
            }

            if (! empty($validated['consultation_id']) && Schema::hasTable('doctor_consultations')) {
                $consultation = DoctorConsultation::query()->find((int) $validated['consultation_id']);
                if ($consultation) {
                    $consultation->doctor_id ??= $doctor->id;
                    $consultation->status = DoctorConsultation::STATUS_SELESAI;
                    $consultation->handled_at ??= $now;
                    $consultation->status_updated_at = $now;
                    $consultation->save();
                }
            }

            if (! empty($validated['reservation_id']) && Schema::hasTable('reservations')) {
                $reservation = Reservation::query()->find((int) $validated['reservation_id']);
                if ($reservation && $reservation->status !== Reservation::STATUS_CANCELLED) {
                    $reservation->status = Reservation::STATUS_COMPLETED;
                    $reservation->completed_at ??= $now;
                    $reservation->status_updated_at = $now;
                    $reservation->save();
                }
            }

            return $record->fresh(['pet.owner', 'doctor', 'prescriptions', 'reservation', 'consultation']);
        });

        $notifier->notifyMedicalRecordReady($record);

        return response()->json([
            'message' => "Rekam medis {$record->record_code} dan resep dokter berhasil disimpan.",
            'medicalRecord' => $record->toWorkspaceArray(),
            'dashboard' => $workspace->buildPayload($doctor, ['initialTab' => 'records']),
        ], 201);
    }
}
