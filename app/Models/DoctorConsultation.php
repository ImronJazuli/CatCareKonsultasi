<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class DoctorConsultation extends Model
{
    use HasFactory;

    public const URGENCY_DARURAT = 'DARURAT';

    public const URGENCY_SEGERA = 'SEGERA';

    public const URGENCY_PANTAU = 'PANTAU';

    public const URGENCIES = [
        self::URGENCY_DARURAT,
        self::URGENCY_SEGERA,
        self::URGENCY_PANTAU,
    ];

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DITANGANI = 'ditangani';

    public const STATUS_DIJADWALKAN = 'dijadwalkan';

    public const STATUS_SELESAI = 'selesai';

    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DITANGANI,
        self::STATUS_DIJADWALKAN,
        self::STATUS_SELESAI,
    ];

    public const VISIT_TYPES = [
        'Skrining AI',
        'Janji Klinik',
        'Tindak Lanjut',
    ];

    public const PET_TYPES = [
        'Kucing',
        'Anjing',
    ];

    protected $fillable = [
        'queue_code',
        'customer_id',
        'pet_id',
        'doctor_id',
        'customer_name',
        'pet_name',
        'pet_type',
        'pet_age',
        'urgency',
        'status',
        'visit_type',
        'scheduled_at',
        'complaint',
        'doctor_notes',
        'action_plan',
        'recommended_product_id',
        'recommended_dosage',
        'handled_at',
        'status_updated_at',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'handled_at' => 'datetime',
            'status_updated_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function pet(): BelongsTo
    {
        return $this->belongsTo(Pet::class, 'pet_id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function recommendedProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'recommended_product_id');
    }

    public function messages()
    {
        return $this->hasMany(ConsultationMessage::class, 'consultation_id')->orderBy('id');
    }

    public function medicalRecords()
    {
        return $this->hasMany(MedicalRecord::class, 'consultation_id')->latest('id');
    }

    public static function generateQueueCode(): string
    {
        return 'KSL-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
    }
}
