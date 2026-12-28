<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'record_code',
        'consultation_id',
        'reservation_id',
        'pet_id',
        'doctor_id',
        'examination_notes',
        'diagnosis',
        'treatment_action',
        'weight_kg',
        'temperature_c',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'weight_kg' => 'float',
            'temperature_c' => 'float',
            'recorded_at' => 'datetime',
        ];
    }

    public static function generateRecordCode(): string
    {
        return 'RKM-'.now()->format('Ymd').'-'.strtoupper(Str::random(5));
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(DoctorConsultation::class, 'consultation_id');
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class)->orderBy('id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toWorkspaceArray(): array
    {
        return [
            'id' => $this->id,
            'recordCode' => $this->record_code,
            'consultationId' => $this->consultation_id,
            'reservationId' => $this->reservation_id,
            'reservationCode' => $this->reservation?->reservation_code,
            'petId' => $this->pet_id,
            'petName' => $this->pet?->name ?? '-',
            'petSpecies' => $this->pet?->species ?? '-',
            'petAvatarUrl' => $this->pet
                ? $this->pet->avatarUrl()
                : Pet::resolvePoolAvatar('Kucing', (string) ($this->record_code ?? 'pet'), null, null, (int) $this->id)['url'],
            'ownerName' => $this->pet?->owner?->name ?? '-',
            'doctorId' => $this->doctor_id,
            'doctorName' => $this->doctor?->name ?? 'Dokter Hewan',
            'examinationNotes' => $this->examination_notes,
            'diagnosis' => $this->diagnosis,
            'treatmentAction' => $this->treatment_action,
            'weightKg' => $this->weight_kg,
            'temperatureC' => $this->temperature_c,
            'recordedAtLabel' => ($this->recorded_at ?? $this->created_at)?->format('d M Y, H:i') ?? '-',
            'prescriptions' => $this->prescriptions->map(fn (Prescription $p) => $p->toWorkspaceArray())->values()->all(),
        ];
    }
}
