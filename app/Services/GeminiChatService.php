<?php

namespace App\Services;

use App\Exceptions\GeminiServiceException;
use App\Models\ChatMessage;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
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
     * Send the conversation history plus new user message to Gemini REST API,
     * or return a simulated screening response ONLY when CHAT_MOCK=true.
     *
     * @param  Collection<int, ChatMessage>  $history
     *
     * @throws GeminiServiceException
     */
    public function sendMessage(Collection $history, string $newMessage): string
    {
        if ($this->isMockMode()) {
            return $this->generateMockReply($history, $newMessage);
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
                            ['text' => (string) config('catcare.system_instruction')],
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

        return $replyText;
    }

    /**
     * Generate a realistic offline PetCare simulation response following SYSTEM_INSTRUCTION.
     *
     * @param  Collection<int, ChatMessage>  $history
     */
    private function generateMockReply(Collection $history, string $newMessage): string
    {
        $lower = mb_strtolower($newMessage);

        $unsupportedPets = ['kelinci', 'hamster', 'burung', 'reptil', 'kura-kura', 'iguana', 'ikan', 'ular', 'marmut'];
        foreach ($unsupportedPets as $pet) {
            if (str_contains($lower, $pet)) {
                return "Mohon maaf, saat ini layanan skrining Cat Care hanya mencakup kucing dan anjing. Untuk keluhan pada {$pet}, silakan langsung berkonsultasi dengan dokter hewan terdekat agar mendapatkan penanganan yang tepat.";
            }
        }

        $offTopics = ['coding', 'laravel', 'php', 'python', 'politik', 'pr sekolah', 'matematika', 'presiden', 'saham', 'crypto'];
        foreach ($offTopics as $topic) {
            if (str_contains($lower, $topic)) {
                return 'Maaf, saya hanya dapat membantu konsultasi seputar kesehatan dan perawatan kucing atau anjing. Silakan ceritakan keluhan hewan peliharaan Anda agar bisa saya bantu skrining awal.';
            }
        }

        $emergencyKeywords = [
            'kejang', 'sesak', 'sulit bernapas', 'susah napas', 'berdarah', 'perdarahan',
            'keracunan', 'racun', 'cokelat', 'paracetamol', 'ibuprofen', 'tidak bisa kencing',
            'perut membesar', 'pingsan', 'tertabrak',
        ];
        foreach ($emergencyKeywords as $kw) {
            if (str_contains($lower, $kw)) {
                return "Kondisi yang Anda sampaikan termasuk tanda bahaya serius yang memerlukan penanganan medis segera. Jangan memberikan obat manusia atau menunggu gejala memburuk.\n\nHarap segera bawa kucing atau anjing Anda ke klinik atau UGD dokter hewan terdekat sekarang juga. Hasil skrining ini bukan diagnosis dan tidak menggantikan dokter hewan.\n\nTingkat urgensi: DARURAT";
            }
        }

        $animal = str_contains($lower, 'anjing') ? 'anjing' : 'kucing';
        $userTurns = $history->where('role', ChatMessage::ROLE_USER)->count();

        if ($userTurns === 0) {
            return "Halo, terima kasih sudah menghubungi Cat Care. Saya mengerti kekhawatiran Anda terhadap kondisi {$animal} Anda.\n\nUntuk membantu skrining awal, boleh informasikan:\n1. Apa ras, perkiraan umur, berat badan, dan status vaksinasi {$animal} Anda?\n2. Apakah nafsu makan dan minumnya masih normal, serta bagaimana kondisi BAB dan BAK sejak keluhan muncul?";
        }

        $isModerate = str_contains($lower, 'muntah')
            || str_contains($lower, 'diare')
            || str_contains($lower, 'mencret')
            || str_contains($lower, 'demam')
            || str_contains($lower, 'lemas')
            || str_contains($lower, 'tidak mau makan');

        if ($isModerate) {
            return "Terima kasih atas informasi tambahannya. Berdasarkan keluhan yang disampaikan, kemungkinan penyebab umum dapat berasal dari gangguan pencernaan ringan, perubahan pakan, infeksi virus atau parasit, maupun stres lingkungan. Perlu diingat bahwa hasil skrining ini BUKAN diagnosis pasti dan tidak menggantikan pemeriksaan dokter hewan.\n\nPerawatan awal yang aman di rumah yaitu memastikan hewan tetap terhidrasi dengan air minum bersih, beristirahat di ruangan tenang, dan jangan pernah memberikan obat manusia seperti paracetamol atau ibuprofen.\n\nWaspadai tanda bahaya seperti muntah terus-menerus, diare berdarah, lemas berat, atau tidak mau minum sama sekali. Disarankan membuat janji pemeriksaan ke dokter hewan dalam 24 jam.\n\nTingkat urgensi: SEGERA";
        }

        return "Terima kasih telah melengkapi data {$animal} Anda. Keluhan ringan seperti ini dapat dipicu oleh iritasi ringan, alergi lingkungan, atau perubahan cuaca. Hasil skrining awal ini BUKAN diagnosis dan tidak menggantikan pemeriksaan dokter hewan.\n\nSebagai langkah aman di rumah, jaga kebersihan area sekitar hewan, pastikan asupan air minum cukup, serta pantau nafsu makan dan aktivitas hariannya. Hindari memberikan obat manusia tanpa resep dokter hewan.\n\nJika keluhan tidak membaik dalam 1-2 hari atau muncul tanda lemas, muntah, dan sesak napas, segera periksakan ke dokter hewan.\n\nTingkat urgensi: PANTAU";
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
