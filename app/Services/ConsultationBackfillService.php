<?php

namespace App\Services;

use App\Models\ConsultationMessage;
use App\Models\DoctorConsultation;
use App\Models\MedicalRecord;
use App\Models\Pet;
use App\Models\Prescription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ConsultationBackfillService
{
    /**
     * Idempotently link legacy doctor_consultations rows to pets, consultation_messages,
     * medical_records, and prescriptions.
     *
     * @return array{linked_pets: int, seeded_messages: int, created_records: int}
     */
    public function backfill(): array
    {
        if (! Schema::hasTable('doctor_consultations')) {
            return ['linked_pets' => 0, 'seeded_messages' => 0, 'created_records' => 0];
        }

        $hasPets = Schema::hasTable('pets');
        $hasMessages = Schema::hasTable('consultation_messages');
        $hasMedicalRecords = Schema::hasTable('medical_records');
        $hasPrescriptions = Schema::hasTable('prescriptions');
        $linkedPets = 0;
        $seededMessages = 0;
        $createdRecords = 0;

        DoctorConsultation::query()->with('recommendedProduct')->orderBy('id')->chunkById(100, function ($chunk) use ($hasPets, $hasMessages, $hasMedicalRecords, $hasPrescriptions, &$linkedPets, &$seededMessages, &$createdRecords): void {
            foreach ($chunk as $consultation) {
                DB::transaction(function () use ($consultation, $hasPets, $hasMessages, $hasMedicalRecords, $hasPrescriptions, &$linkedPets, &$seededMessages, &$createdRecords): void {
                    $dirty = false;

                    if ($hasPets && ! $consultation->pet_id && $consultation->customer_id && $consultation->pet_name) {
                        $species = in_array($consultation->pet_type, Pet::SPECIES, true) ? $consultation->pet_type : 'Kucing';
                        $pet = Pet::firstOrCreate(
                            [
                                'user_id' => $consultation->customer_id,
                                'name' => trim((string) $consultation->pet_name),
                                'species' => $species,
                            ],
                            [
                                'age_text' => $consultation->pet_age,
                                'vaccination_status' => 'tidak_tahu',
                            ],
                        );
                        $consultation->pet_id = $pet->id;
                        $dirty = true;
                        $linkedPets++;
                    }

                    if (! $consultation->status_updated_at) {
                        $consultation->status_updated_at = $consultation->handled_at
                            ?? $consultation->updated_at
                            ?? $consultation->created_at
                            ?? now();
                        $dirty = true;
                    }

                    if ($dirty) {
                        $consultation->save();
                    }

                    if ($hasMessages && ! $consultation->messages()->exists()) {
                        if (filled($consultation->complaint)) {
                            $msg = new ConsultationMessage([
                                'consultation_id' => $consultation->id,
                                'sender_id' => $consultation->customer_id,
                                'sender_role' => ConsultationMessage::SENDER_CUSTOMER,
                                'message' => trim((string) $consultation->complaint),
                            ]);
                            $msg->created_at = $consultation->created_at ?? now();
                            $msg->updated_at = $consultation->created_at ?? now();
                            $msg->save();
                            $seededMessages++;
                        }

                        if (filled($consultation->doctor_notes)) {
                            $docMsg = new ConsultationMessage([
                                'consultation_id' => $consultation->id,
                                'sender_id' => $consultation->doctor_id,
                                'sender_role' => ConsultationMessage::SENDER_DOKTER,
                                'message' => trim((string) $consultation->doctor_notes),
                            ]);
                            $ts = $consultation->handled_at ?? $consultation->updated_at ?? now();
                            $docMsg->created_at = $ts;
                            $docMsg->updated_at = $ts;
                            $docMsg->save();
                            $seededMessages++;
                        }
                    }

                    $hasClinicalSummary = filled($consultation->doctor_notes)
                        || filled($consultation->action_plan)
                        || filled($consultation->recommended_dosage);

                    if (
                        $hasMedicalRecords
                        && $hasClinicalSummary
                        && $consultation->pet_id
                        && $consultation->doctor_id
                        && ! MedicalRecord::query()->where('consultation_id', $consultation->id)->exists()
                    ) {
                        $record = MedicalRecord::create([
                            'record_code' => MedicalRecord::generateRecordCode(),
                            'consultation_id' => $consultation->id,
                            'pet_id' => $consultation->pet_id,
                            'doctor_id' => $consultation->doctor_id,
                            'examination_notes' => (string) ($consultation->complaint ?: 'Pemeriksaan konsultasi awal.'),
                            'diagnosis' => (string) ($consultation->doctor_notes ?: 'Evaluasi klinis umum.'),
                            'treatment_action' => (string) ($consultation->action_plan ?: 'Observasi & perawatan sesuai anjuran dokter.'),
                            'recorded_at' => $consultation->handled_at ?? $consultation->updated_at ?? now(),
                        ]);
                        $createdRecords++;

                        if ($hasPrescriptions && ($consultation->recommendedProduct || filled($consultation->recommended_dosage))) {
                            Prescription::create([
                                'medical_record_id' => $record->id,
                                'medicine_name' => $consultation->recommendedProduct?->name ?? 'Terapi / Suplemen Anjuran Dokter',
                                'dosage' => (string) ($consultation->recommended_dosage ?: 'Sesuai anjuran pemeriksaan'),
                                'instructions' => $consultation->action_plan,
                            ]);
                        }
                    }
                });
            }
        });

        return [
            'linked_pets' => $linkedPets,
            'seeded_messages' => $seededMessages,
            'created_records' => $createdRecords,
        ];
    }
}
