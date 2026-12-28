<?php

namespace App\Services;

use App\Exceptions\GeminiServiceException;
use App\Models\ChatbotReference;
use App\Models\ChatMessage;
use App\Models\Pet;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class GeminiChatService
{
    private const ENDPOINT_BASE = 'https://generativelanguage.googleapis.com/v1beta/models';

    public function isMockMode(): bool
    {
        return filter_var(config('services.gemini.mock', false), FILTER_VALIDATE_BOOLEAN);
    }

    public function isLiveConfigured(): bool
    {
        return ! $this->isMockMode() && trim((string) config('services.gemini.api_key')) !== '';
    }

    /**
     * Backward-compatible string wrapper.
     *
     * @param  Collection<int, ChatMessage>  $history
     *
     * @throws GeminiServiceException
     */
    public function sendMessage(Collection $history, string $newMessage, ?Pet $pet = null): string
    {
        return $this->generateScreeningReply($history, $newMessage, $pet)['text'];
    }

    /**
     * Send conversation history + DB references + pet context to Gemini REST API,
     * or generate a transparent simulation reply ONLY when CHAT_MOCK=true.
     *
     * @param  Collection<int, ChatMessage>  $history
     * @return array{
     *     text: string,
     *     mode: string,
     *     reference_ids: array<int, int>,
     *     references: array<int, array{id: int, title: string, category: string}>
     * }
     *
     * @throws GeminiServiceException
     */
    public function generateScreeningReply(Collection $history, string $newMessage, ?Pet $pet = null): array
    {
        $matchedRefs = $this->resolveReferences($newMessage, $pet?->species);
        $referenceIds = $matchedRefs->pluck('id')->map(fn ($id) => (int) $id)->values()->all();
        $referenceSummaries = $matchedRefs->map(fn (ChatbotReference $ref) => [
            'id' => (int) $ref->id,
            'title' => $ref->title,
            'category' => $ref->category,
        ])->values()->all();

        if ($this->isMockMode()) {
            Log::warning('CatCare chatbot generated a MOCK reply (CHAT_MOCK=true).', [
                'model' => config('services.gemini.model'),
                'reference_ids' => $referenceIds,
                'pet_id' => $pet?->id,
            ]);

            return [
                'text' => $this->generateMockReply($history, $newMessage, $matchedRefs, $pet),
                'mode' => 'mock',
                'reference_ids' => $referenceIds,
                'references' => $referenceSummaries,
            ];
        }

        $apiKey = trim((string) config('services.gemini.api_key'));
        $model = trim((string) config('services.gemini.model', 'gemini-3.5-flash'));

        if ($apiKey === '') {
            Log::error('Gemini API request aborted because GEMINI_API_KEY is empty while CHAT_MOCK is disabled.', [
                'model' => $model,
                'chat_mock' => false,
            ]);

            throw new GeminiServiceException(
                'Layanan AI belum dapat digunakan karena kunci API Gemini (GEMINI_API_KEY) belum dikonfigurasi pada server dan mode simulasi (CHAT_MOCK) nonaktif.'
            );
        }

        $contents = [];

        foreach ($history->take(-40) as $message) {
            $role = $message->role === ChatMessage::ROLE_MODEL ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [
                    ['text' => $message->content],
                ],
            ];
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $newMessage],
            ],
        ];

        $endpoint = sprintf('%s/%s:generateContent', self::ENDPOINT_BASE, urlencode($model));

        try {
            $response = Http::withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
                ->acceptJson()
                ->timeout(30)
                ->post($endpoint, [
                    'systemInstruction' => [
                        'parts' => [
                            ['text' => $this->buildSystemInstruction($matchedRefs, $pet)],
                        ],
                    ],
                    'contents' => $contents,
                ]);
        } catch (ConnectionException $e) {
            Log::warning('Gemini API connection timed out or failed.', [
                'model' => $model,
                'exception' => class_basename($e),
            ]);

            throw new GeminiServiceException(
                'Koneksi ke layanan AI memakan waktu terlalu lama. Silakan coba lagi beberapa saat.'
            );
        } catch (Throwable $e) {
            Log::warning('Gemini API unexpected transport failure.', [
                'model' => $model,
                'exception' => class_basename($e),
            ]);

            throw new GeminiServiceException(
                'Maaf, layanan konsultasi AI sedang tidak dapat dihubungi. Silakan coba lagi.'
            );
        }

        if ($response->failed()) {
            $status = $response->status();
            Log::warning('Gemini API returned non-success status.', [
                'model' => $model,
                'status' => $status,
            ]);

            if ($status === 429) {
                throw new GeminiServiceException(
                    'Layanan AI sedang sibuk karena banyak permintaan. Tunggu beberapa detik lalu coba lagi.'
                );
            }

            if (in_array($status, [401, 403], true)) {
                throw new GeminiServiceException(
                    'Konfigurasi autentikasi layanan AI bermasalah. Hubungi administrator.'
                );
            }

            throw new GeminiServiceException(
                'Maaf, asisten AI gagal memproses pertanyaan saat ini. Silakan coba lagi.'
            );
        }

        $parts = $response->json('candidates.0.content.parts', []);
        $replyText = $this->extractTextFromParts(is_array($parts) ? $parts : []);

        if ($replyText === '') {
            Log::warning('Gemini API returned empty reply content.', [
                'model' => $model,
                'finish_reason' => $response->json('candidates.0.finishReason'),
            ]);

            throw new GeminiServiceException(
                'Maaf, asisten AI tidak menghasilkan jawaban untuk pesan ini. Coba ubah kalimat pertanyaan Anda.'
            );
        }

        return [
            'text' => $replyText,
            'mode' => 'live',
            'reference_ids' => $referenceIds,
            'references' => $referenceSummaries,
        ];
    }

    /**
     * @return Collection<int, ChatbotReference>
     */
    public function resolveReferences(string $message, ?string $species = null): Collection
    {
        if (! Schema::hasTable('chatbot_references')) {
            return collect();
        }

        $allActive = ChatbotReference::query()
            ->active()
            ->orderByDesc('id')
            ->get();

        if ($allActive->isEmpty()) {
            return collect();
        }

        $scored = $allActive
            ->map(fn (ChatbotReference $ref) => [
                'ref' => $ref,
                'score' => $ref->matchScore($message, $species),
            ])
            ->filter(fn (array $item) => $item['score'] > 0)
            ->sortByDesc('score')
            ->take(3)
            ->pluck('ref')
            ->values();

        if ($scored->isNotEmpty()) {
            return $scored;
        }

        // Fall back to up to 2 general references matching the species if any exist
        return $allActive
            ->filter(fn (ChatbotReference $ref) => ! $species || $ref->pet_type === 'Kucing & Anjing' || strcasecmp($ref->pet_type, $species) === 0)
            ->take(2)
            ->values();
    }

    /**
     * @param  Collection<int, ChatbotReference>  $references
     */
    private function buildSystemInstruction(Collection $references, ?Pet $pet): string
    {
        $base = trim((string) config('catcare.system_instruction'));
        $sections = [$base];

        $sections[] = "PENEGASAN KEAMANAN MEDIS:\nSelalu tegaskan secara jelas bahwa jawaban AI merupakan skrining awal dan BUKAN pengganti diagnosis atau pemeriksaan langsung oleh dokter hewan. Jangan meresepkan obat keras/antibiotik.";

        if ($pet) {
            $petLines = [
                'DATA PASIEN TERDAFTAR:',
                "- Nama: {$pet->name} ({$pet->species})",
                '- Ras: '.($pet->breed ?: 'Tidak tercatat'),
                '- Jenis kelamin: '.($pet->gender ?: 'Tidak tercatat'),
                '- Perkiraan umur: '.$pet->displayAge(),
                '- Berat badan: '.$pet->weightLabel(),
                '- Sterilisasi: '.$pet->sterilizationLabel(),
                '- Status vaksin: '.$pet->vaccinationLabel().($pet->vaccine_history ? " ({$pet->vaccine_history})" : ''),
                '- Alergi diketahui: '.($pet->allergies ?: 'Tidak ada catatan'),
            ];
            if ($pet->medical_notes) {
                $petLines[] = "- Catatan medis sebelumnya: {$pet->medical_notes}";
            }
            $sections[] = implode("\n", $petLines);
        }

        if ($references->isNotEmpty()) {
            $refLines = ['RUJUKAN RESMI KLINIK BCR PETCARE (UTAMAKAN SEBAGAI PANDUAN):'];
            foreach ($references as $ref) {
                $urgency = $ref->urgency_hint ? " [Saran urgensi: {$ref->urgency_hint}]" : '';
                $refLines[] = "- {$ref->title} ({$ref->category}, {$ref->pet_type}){$urgency}: {$ref->content}";
            }
            $sections[] = implode("\n", $refLines);
        }

        return implode("\n\n", $sections);
    }

    /**
     * @param  Collection<int, ChatMessage>  $history
     * @param  Collection<int, ChatbotReference>  $references
     */
    private function generateMockReply(Collection $history, string $newMessage, Collection $references, ?Pet $pet): string
    {
        $lower = mb_strtolower($newMessage);

        $unsupportedPets = ['kelinci', 'hamster', 'burung', 'reptil', 'kura-kura', 'iguana', 'ikan', 'ular', 'marmut'];
        foreach ($unsupportedPets as $otherPet) {
            if (str_contains($lower, $otherPet)) {
                return "Mohon maaf, saat ini layanan skrining BCR Petcare hanya mencakup kucing dan anjing. Untuk keluhan pada {$otherPet}, silakan langsung berkonsultasi dengan dokter hewan terdekat agar mendapatkan penanganan yang tepat.";
            }
        }

        $offTopics = ['coding', 'laravel', 'php', 'python', 'politik', 'pr sekolah', 'matematika', 'presiden', 'saham', 'crypto'];
        foreach ($offTopics as $topic) {
            if (str_contains($lower, $topic)) {
                return 'Maaf, saya hanya dapat membantu konsultasi seputar kesehatan dan perawatan kucing atau anjing. Silakan ceritakan keluhan hewan peliharaan Anda agar bisa saya bantu skrining awal.';
            }
        }

        $matchedPrimary = $references->first(fn (ChatbotReference $r) => $r->matchScore($newMessage, $pet?->species) > 0);

        $emergencyKeywords = [
            'kejang', 'sesak', 'sulit bernapas', 'susah napas', 'berdarah', 'perdarahan',
            'keracunan', 'racun', 'cokelat', 'paracetamol', 'ibuprofen', 'tidak bisa kencing',
            'perut membesar', 'pingsan', 'tertabrak',
        ];
        foreach ($emergencyKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                $extra = $matchedPrimary ? "\n\nPanduan klinik ({$matchedPrimary->title}): {$matchedPrimary->content}" : '';

                return "Kondisi yang Anda sampaikan termasuk tanda bahaya serius yang memerlukan penanganan medis segera. Jangan memberikan obat manusia atau menunggu gejala memburuk.{$extra}\n\nHarap segera bawa kucing atau anjing Anda ke klinik atau UGD dokter hewan terdekat sekarang juga. Hasil skrining ini BUKAN diagnosis dan tidak menggantikan dokter hewan.\n\nTingkat urgensi: DARURAT";
            }
        }

        $animal = $pet?->species ? mb_strtolower($pet->species) : (str_contains($lower, 'anjing') ? 'anjing' : 'kucing');
        $petLabel = $pet ? "{$pet->name} ({$pet->species})" : "{$animal} Anda";
        $userTurns = $history->where('role', ChatMessage::ROLE_USER)->count();

        if ($userTurns === 0 && ! $matchedPrimary) {
            return "Halo, terima kasih sudah menghubungi BCR Petcare. Saya mengerti kekhawatiran Anda terhadap kondisi {$petLabel}.\n\nUntuk membantu skrining awal, boleh informasikan:\n1. Apa ras, perkiraan umur, berat badan, dan status vaksinasi {$animal} Anda?\n2. Apakah nafsu makan dan minumnya masih normal, serta bagaimana kondisi BAB dan BAK sejak keluhan muncul?\n\nCatatan: Hasil skrining AI bukan pengganti diagnosis dokter hewan.";
        }

        if ($matchedPrimary) {
            $urgency = $matchedPrimary->urgency_hint ?: 'PANTAU';

            return "Berdasarkan rujukan klinik BCR Petcare ({$matchedPrimary->title}) untuk {$petLabel}:\n{$matchedPrimary->content}\n\nHasil skrining ini BUKAN diagnosis dan tidak menggantikan pemeriksaan langsung oleh dokter hewan. Bila gejala memburuk, silakan jadwalkan reservasi pemeriksaan ke dokter hewan kami.\n\nTingkat urgensi: {$urgency}";
        }

        $isModerate = str_contains($lower, 'muntah')
            || str_contains($lower, 'diare')
            || str_contains($lower, 'mencret')
            || str_contains($lower, 'demam')
            || str_contains($lower, 'lemas')
            || str_contains($lower, 'tidak mau makan');

        if ($isModerate) {
            return "Terima kasih atas informasi tambahannya untuk {$petLabel}. Keluhan ini perlu diwaspadai risiko dehidrasi atau infeksi. Perlu diingat bahwa hasil skrining ini BUKAN diagnosis pasti dan tidak menggantikan pemeriksaan dokter hewan.\n\nPastikan asupan air minum cukup, istirahat di ruang tenang, dan jangan berikan obat manusia. Disarankan membuat janji pemeriksaan ke dokter hewan dalam 24 jam.\n\nTingkat urgensi: SEGERA";
        }

        return "Terima kasih telah melengkapi data {$petLabel}. Keluhan ringan ini dapat dipantau dulu di rumah sambil memastikan asupan air minum cukup dan nafsu makan terjaga. Hasil skrining awal ini BUKAN diagnosis dan tidak menggantikan pemeriksaan dokter hewan.\n\nJika keluhan tidak membaik dalam 1-2 hari atau muncul tanda lemas, muntah, dan sesak napas, segera periksakan ke dokter hewan.\n\nTingkat urgensi: PANTAU";
    }

    /**
     * Extract visible model text while skipping internal thought parts if present.
     *
     * @param  array<int, array<string, mixed>>  $parts
     */
    private function extractTextFromParts(array $parts): string
    {
        $visibleSegments = [];
        $fallbackSegments = [];

        foreach ($parts as $part) {
            if (! is_array($part) || ! isset($part['text']) || ! is_string($part['text'])) {
                continue;
            }

            $text = trim($part['text']);
            if ($text === '') {
                continue;
            }

            $fallbackSegments[] = $text;

            if (($part['thought'] ?? false) !== true) {
                $visibleSegments[] = $text;
            }
        }

        $segments = $visibleSegments !== [] ? $visibleSegments : $fallbackSegments;

        return trim(implode("\n\n", $segments));
    }
}
