<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Pet extends Model
{
    use HasFactory;

    public const SPECIES = [
        'Kucing',
        'Anjing',
    ];

    public const GENDERS = [
        'Jantan',
        'Betina',
    ];

    public const VACCINATION_LABELS = [
        'lengkap' => 'Vaksin Lengkap',
        'sebagian' => 'Sebagian / Berkala',
        'belum' => 'Belum Vaksin',
        'tidak_tahu' => 'Belum Diketahui',
    ];

    public const COMMON_BREEDS = [
        'Kucing' => [
            'Domestik Shorthair',
            'Persian',
            'British Shorthair',
            'Scottish Fold',
            'Ragdoll',
            'Maine Coon',
            'Bengal',
            'Anggora',
            'Himalaya',
            'Campuran (Mix)',
        ],
        'Anjing' => [
            'Golden Retriever',
            'Poodle / Toy Poodle',
            'Pomeranian',
            'Shih Tzu',
            'Maltese',
            'French Bulldog',
            'Siberian Husky',
            'Welsh Corgi',
            'Beagle',
            'Anjing Kampung / Mix',
        ],
    ];

    public const RECOMMENDED_VACCINES = [
        'Kucing' => 'FVRCP (Panleukopenia, Calici, Rhinotracheitis), Rabies, FeLV',
        'Anjing' => 'DHPP/DAPP (Distemper, Parvo, Adenovirus, Parainfluenza), Rabies, Leptospirosis, Bordetella',
    ];

    protected $fillable = [
        'user_id',
        'name',
        'species',
        'breed',
        'gender',
        'color_markings',
        'birth_date',
        'age_text',
        'weight_kg',
        'is_sterilized',
        'microchip_number',
        'vaccination_status',
        'vaccine_history',
        'allergies',
        'medical_notes',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'weight_kg' => 'float',
            'is_sterilized' => 'boolean',
        ];
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(DoctorConsultation::class, 'pet_id');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class, 'pet_id');
    }

    public function medicalRecords(): HasMany
    {
        return $this->hasMany(MedicalRecord::class, 'pet_id')->latest('id');
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function displayAge(): string
    {
        if ($this->birth_date) {
            $diff = $this->birth_date->diff(now());
            if ($diff->y > 0 && $diff->m > 0) {
                return "{$diff->y} tahun {$diff->m} bulan";
            }
            if ($diff->y > 0) {
                return "{$diff->y} tahun";
            }
            if ($diff->m > 0) {
                return "{$diff->m} bulan";
            }

            return max(1, (int) $diff->d).' hari';
        }

        if (! empty($this->age_text)) {
            return (string) $this->age_text;
        }

        return 'Usia belum dicatat';
    }

    public function sterilizationLabel(): string
    {
        if ($this->is_sterilized === true) {
            return 'Sudah Steril';
        }

        if ($this->is_sterilized === false) {
            return 'Belum Steril';
        }

        return 'Belum Diketahui';
    }

    public function vaccinationLabel(): string
    {
        return self::VACCINATION_LABELS[$this->vaccination_status] ?? 'Belum Vaksin';
    }

    public function weightLabel(): string
    {
        if ($this->weight_kg === null) {
            return '-';
        }

        $formatted = rtrim(rtrim(number_format((float) $this->weight_kg, 2, '.', ''), '0'), '.');

        return "{$formatted} kg";
    }

    /**
     * Resolve deterministic real Unsplash photo metadata for any pet (even unlinked consultations).
     *
     * @return array{path: string, url: string, label: string, source: string}
     */
    public static function resolvePoolAvatar(
        string $species,
        ?string $name = '',
        ?string $breed = null,
        ?string $color = null,
        int $id = 0
    ): array {
        $key = mb_strtolower(trim($species)) === 'anjing' ? 'dog' : 'cat';
        $pool = config("pet_avatars.{$key}", []);

        if (empty($pool)) {
            $fallback = $key === 'dog'
                ? 'images/pets/unsplash/dog_01_golden.jpg'
                : 'images/pets/unsplash/cat_03_orange_kitten_rest.jpg';

            return [
                'path' => $fallback,
                'url' => asset($fallback),
                'label' => $key === 'dog' ? 'Anjing' : 'Kucing',
                'source' => 'pool',
            ];
        }

        $haystack = mb_strtolower(trim(($breed ?? '').' '.($color ?? '').' '.($name ?? '')));
        $matches = [];

        if ($haystack !== '') {
            foreach ($pool as $entry) {
                foreach ($entry['keywords'] ?? [] as $kw) {
                    if ($kw !== '' && str_contains($haystack, mb_strtolower((string) $kw))) {
                        $matches[] = $entry;
                        break;
                    }
                }
            }
        }

        $candidates = ! empty($matches) ? $matches : $pool;
        $seed = mb_strtolower(trim((string) $name)).'|'.$id.'|'.mb_strtolower(trim((string) $breed));
        $chosen = $candidates[abs(crc32($seed)) % count($candidates)];

        return [
            'path' => $chosen['path'],
            'url' => asset($chosen['path']),
            'label' => $chosen['label'] ?? ($key === 'dog' ? 'Anjing' : 'Kucing'),
            'source' => 'pool',
        ];
    }

    public function hasUploadedPhoto(): bool
    {
        return ! empty($this->photo_path) && Storage::disk('public')->exists($this->photo_path);
    }

    public function avatarUrl(): string
    {
        if ($this->hasUploadedPhoto()) {
            return asset('storage/'.ltrim((string) $this->photo_path, '/'));
        }

        return self::resolvePoolAvatar(
            (string) $this->species,
            (string) $this->name,
            $this->breed,
            $this->color_markings,
            (int) $this->id
        )['url'];
    }

    public function avatarSource(): string
    {
        return $this->hasUploadedPhoto() ? 'uploaded' : 'pool';
    }

    public function avatarLabel(): string
    {
        if ($this->hasUploadedPhoto()) {
            return 'Foto Upload Sendiri';
        }

        return 'Otomatis · '.self::resolvePoolAvatar(
            (string) $this->species,
            (string) $this->name,
            $this->breed,
            $this->color_markings,
            (int) $this->id
        )['label'];
    }
}
