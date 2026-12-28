<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChatbotReference extends Model
{
    use HasFactory;

    public const PET_TYPES = [
        'Kucing & Anjing',
        'Kucing',
        'Anjing',
    ];

    public const CATEGORIES = [
        'Gawat Darurat',
        'Pencernaan',
        'Kulit & Parasit',
        'Pernapasan',
        'Urinaria',
        'Nutrisi & Pencegahan',
    ];

    public const URGENCY_HINTS = [
        'DARURAT',
        'SEGERA',
        'PANTAU',
    ];

    protected $fillable = [
        'title',
        'category',
        'pet_type',
        'keywords',
        'content',
        'urgency_hint',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function matchScore(string $text, ?string $species = null): int
    {
        if (! $this->is_active) {
            return 0;
        }

        if ($species && $this->pet_type !== 'Kucing & Anjing' && strcasecmp($this->pet_type, $species) !== 0) {
            return 0;
        }

        $haystack = mb_strtolower($text);
        $score = 0;

        $keywordList = array_filter(array_map(
            fn (string $kw) => mb_strtolower(trim($kw)),
            preg_split('/[,;\n]+/', (string) $this->keywords) ?: [],
        ));

        foreach ($keywordList as $kw) {
            if ($kw !== '' && str_contains($haystack, $kw)) {
                $score += 3;
            }
        }

        if (str_contains($haystack, mb_strtolower($this->category))) {
            $score += 2;
        }

        foreach (preg_split('/\s+/', mb_strtolower($this->title)) ?: [] as $word) {
            if (mb_strlen($word) >= 4 && str_contains($haystack, $word)) {
                $score += 1;
            }
        }

        return $score;
    }

    /**
     * @return array<string, mixed>
     */
    public function toWorkspaceArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category' => $this->category,
            'petType' => $this->pet_type,
            'keywords' => $this->keywords,
            'content' => $this->content,
            'urgencyHint' => $this->urgency_hint,
            'isActive' => (bool) $this->is_active,
            'updatedByName' => $this->updatedBy?->name ?? 'Sistem',
            'updatedAtLabel' => $this->updated_at?->format('d M Y, H:i') ?? '-',
        ];
    }
}
