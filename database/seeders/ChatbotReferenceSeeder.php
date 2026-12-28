<?php

namespace Database\Seeders;

use App\Models\ChatbotReference;
use App\Models\User;
use Illuminate\Database\Seeder;

class ChatbotReferenceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->first();

        $references = [
            [
                'title' => 'Tanda Bahaya Gawat Darurat & Keracunan',
                'category' => 'Gawat Darurat',
                'pet_type' => 'Kucing & Anjing',
                'keywords' => 'kejang, sesak, susah napas, sulit bernapas, berdarah, perdarahan, pingsan, tertabrak, keracunan, cokelat, bawang, paracetamol, ibuprofen',
                'urgency_hint' => 'DARURAT',
                'content' => 'Kejang, kesulitan bernapas, perdarahan aktif, penurunan kesadaran, atau dugaan paparan zat toksik (cokelat, bawang, anggur, paracetamol/ibuprofen) membutuhkan pertolongan darurat segera di klinik dokter hewan. Jangan memaksakan muntah atau memberi obat manusia.',
                'is_active' => true,
            ],
            [
                'title' => 'Susah Buang Air Kecil / FLUTD pada Kucing',
                'category' => 'Urinaria',
                'pet_type' => 'Kucing',
                'keywords' => 'tidak bisa kencing, susah kencing, pipis berdarah, jongkok lama di pasir, mengeong saat kencing, flutd, saluran kemih',
                'urgency_hint' => 'DARURAT',
                'content' => 'Kucing (terutama jantan) yang mengejan di kotak pasir namun urine tidak keluar atau bercampur darah berisiko mengalami sumbatan uretra (FLUTD obstruktif). Kondisi ini darurat medis dan dapat membahayakan ginjal bila tertunda lebih dari 12–24 jam.',
                'is_active' => true,
            ],
            [
                'title' => 'Gangguan Pencernaan: Muntah & Diare Akut',
                'category' => 'Pencernaan',
                'pet_type' => 'Kucing & Anjing',
                'keywords' => 'muntah, diare, mencret, tidak mau makan, lemas, feses lembek, dehidrasi, cacingan',
                'urgency_hint' => 'SEGERA',
                'content' => 'Muntah atau diare berulang disertai lemas dan penurunan nafsu makan berisiko memicu dehidrasi. Pantau asupan air minum dalam porsi kecil sering, hindari perubahan pakan mendadak, dan jadwalkan pemeriksaan dokter hewan dalam <= 24 jam (atau segera bila disertai darah).',
                'is_active' => true,
            ],
            [
                'title' => 'Infeksi Saluran Napas Atas (Flu Kucing & Batuk Anjing)',
                'category' => 'Pernapasan',
                'pet_type' => 'Kucing & Anjing',
                'keywords' => 'bersin, pilek, ingus, mata berair, belekan, batuk, suara serak, demam',
                'urgency_hint' => 'SEGERA',
                'content' => 'Bersin berulang, keluar cairan hidung/mata, atau batuk kering menandakan iritasi atau infeksi saluran pernapasan atas. Jaga kebersihan area mata dan hidung dengan kasa lembap hangat, pisahkan dari hewan lain bila menular, serta konsultasikan ke dokter hewan bila nafsu makan menurun.',
                'is_active' => true,
            ],
            [
                'title' => 'Dermatitis, Kutu & Jamur Kulit Ringworm',
                'category' => 'Kulit & Parasit',
                'pet_type' => 'Kucing & Anjing',
                'keywords' => 'garuk, gatal, rontok, pitak, kerak, ketombe, kutu, pinjal, tungau telinga, ear mites, koreng',
                'urgency_hint' => 'PANTAU',
                'content' => 'Gatal terus-menerus, kerak di telinga/pangkal ekor, atau kebotakan melingkar perlu evaluasi dokter hewan melalui pemeriksaan kulit/kerokan kulit. Hindari mengoleskan salep kulit manusia dan gunakan hanya produk perawatan yang aman sesuai spesies.',
                'is_active' => true,
            ],
            [
                'title' => 'Panduan Vaksinasi Inti & Sterilisasi Klinik',
                'category' => 'Nutrisi & Pencegahan',
                'pet_type' => 'Kucing & Anjing',
                'keywords' => 'vaksin, vaksinasi, fvrcp, dhpp, rabies, steril, kebiri, obat cacing, jadwal vaksin',
                'urgency_hint' => 'PANTAU',
                'content' => 'Vaksinasi inti kucing meliputi FVRCP dan Rabies, sedangkan anjing meliputi DHPP/DAPP, Rabies, Leptospirosis, dan Bordetella dengan syarat kondisi tubuh sehat dan bebas cacingan. Reservasi konsultasi ke dokter hewan di klinik untuk penjadwalan vaksin atau evaluasi kesiapan steril.',
                'is_active' => true,
            ],
        ];

        foreach ($references as $ref) {
            ChatbotReference::updateOrCreate(
                ['title' => $ref['title']],
                array_merge($ref, ['updated_by' => $admin?->id]),
            );
        }
    }
}
