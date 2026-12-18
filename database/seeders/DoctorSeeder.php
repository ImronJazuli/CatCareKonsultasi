<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\DoctorConsultation;
use App\Models\DoctorProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $drNadia = User::query()->where('email', 'dokter@catcare.test')->first();
        if (! $drNadia) {
            $drNadia = new User();
            $drNadia->fill([
                'name' => 'drh. Nadia Putri, M.Vet.',
                'email' => 'dokter@catcare.test',
                'password' => Hash::make('dokter123'),
            ]);
            $drNadia->role = User::ROLE_DOKTER;
            $drNadia->email_verified_at = now();
            $drNadia->save();
        }

        $drBagas = User::query()->where('email', 'bagas.dokter@catcare.test')->first();
        if (! $drBagas) {
            $drBagas = new User();
            $drBagas->fill([
                'name' => 'drh. Bagas Prakoso',
                'email' => 'bagas.dokter@catcare.test',
                'password' => Hash::make('dokter123'),
            ]);
            $drBagas->role = User::ROLE_DOKTER;
            $drBagas->email_verified_at = now();
            $drBagas->save();
        }

        DoctorProfile::updateOrCreate(
            ['user_id' => $drNadia->id],
            [
                'title' => 'Dokter Hewan Penanggung Jawab',
                'sip_number' => 'SIP-DRH/3174/2026/088',
                'specialization' => 'Penyakit Dalam Kucing & Nutrisi Klinis',
                'practice_days' => 'Senin – Sabtu',
                'practice_hours' => '09:00 – 17:00 WIB',
                'room_name' => 'Poli Kucing 1',
                'is_available' => true,
                'bio' => 'Menangani triase kasus pencernaan, urinaria FLUTD, serta konsultasi nutrisi dan pemulihan kucing.',
            ],
        );

        DoctorProfile::updateOrCreate(
            ['user_id' => $drBagas->id],
            [
                'title' => 'Dokter Hewan Praktisi',
                'sip_number' => 'SIP-DRH/3174/2026/104',
                'specialization' => 'Dermatologi, Bedah Minor & Anjing',
                'practice_days' => 'Selasa – Minggu',
                'practice_hours' => '11:00 – 20:00 WIB',
                'room_name' => 'Poli Bedah & Kulit 2',
                'is_available' => true,
                'bio' => 'Fokus pada kasus kulit, jamur, tungau telinga, perawatan luka, dan vaksinasi anjing serta kucing.',
            ],
        );

        $customer = User::query()->where('email', 'customer@catcare.test')->first();
        $vitamin = Product::query()->where('name', 'like', '%Vitamin%')->first() ?? Product::query()->first();
        $shampo = Product::query()->where('name', 'like', '%Shampo%')->first() ?? $vitamin;
        $royalCanin = Product::query()->where('name', 'like', '%Royal Canin%')->first() ?? $vitamin;

        $samples = [
            [
                'queue_code' => 'KSL-CATCARE-001',
                'customer_id' => $customer?->id,
                'doctor_id' => $drNadia->id,
                'customer_name' => $customer?->name ?? 'Rina Wijaya',
                'pet_name' => 'Mochi',
                'pet_type' => 'Kucing',
                'pet_age' => '2 tahun',
                'urgency' => DoctorConsultation::URGENCY_DARURAT,
                'status' => DoctorConsultation::STATUS_MENUNGGU,
                'visit_type' => 'Skrining AI',
                'scheduled_at' => now()->addHours(1),
                'complaint' => 'Mochi muntah kuning 4 kali sejak pagi, lemas, dan tidak mau minum air.',
                'doctor_notes' => null,
                'action_plan' => null,
                'recommended_product_id' => null,
                'recommended_dosage' => null,
                'handled_at' => null,
            ],
            [
                'queue_code' => 'KSL-CATCARE-002',
                'customer_id' => $customer?->id,
                'doctor_id' => $drBagas->id,
                'customer_name' => 'Dimas Saputra',
                'pet_name' => 'Bruno',
                'pet_type' => 'Anjing',
                'pet_age' => '3 tahun',
                'urgency' => DoctorConsultation::URGENCY_SEGERA,
                'status' => DoctorConsultation::STATUS_DITANGANI,
                'visit_type' => 'Janji Klinik',
                'scheduled_at' => now()->addHours(2),
                'complaint' => 'Garuk-garuk telinga kanan, kulit pangkal ekor memerah dan agak berkerak.',
                'doctor_notes' => 'Suspek otitis eksterna ringan dan dermatitis alergi kutu. Lakukan kerokan kulit saat kunjungan.',
                'action_plan' => 'Mandi dengan shampo anti-kutu lembut dan jaga area telinga tetap kering.',
                'recommended_product_id' => $shampo?->id,
                'recommended_dosage' => 'Mandi terapeutik 1x seminggu selama 3 minggu',
                'handled_at' => now()->subMinutes(35),
            ],
            [
                'queue_code' => 'KSL-CATCARE-003',
                'customer_id' => $customer?->id,
                'doctor_id' => $drNadia->id,
                'customer_name' => 'Salsa Nabila',
                'pet_name' => 'Oreo',
                'pet_type' => 'Kucing',
                'pet_age' => '8 bulan',
                'urgency' => DoctorConsultation::URGENCY_PANTAU,
                'status' => DoctorConsultation::STATUS_DIJADWALKAN,
                'visit_type' => 'Janji Klinik',
                'scheduled_at' => now()->addDay()->setTime(10, 30),
                'complaint' => 'Bulu sedikit kusam dan nafsu makan menurun pasca ganti merk pakan.',
                'doctor_notes' => 'Transisi pakan perlu dilakukan bertahap 7 hari plus dukungan suplemen imun.',
                'action_plan' => 'Campur pakan lama 70% dengan pakan baru 30% di hari ke-1 sampai ke-3.',
                'recommended_product_id' => $vitamin?->id,
                'recommended_dosage' => '2 cm gel per hari setelah makan pagi',
                'handled_at' => now()->subHours(2),
            ],
            [
                'queue_code' => 'KSL-CATCARE-004',
                'customer_id' => $customer?->id,
                'doctor_id' => $drNadia->id,
                'customer_name' => 'Budi Santoso',
                'pet_name' => 'Kuro',
                'pet_type' => 'Kucing',
                'pet_age' => '4 tahun',
                'urgency' => DoctorConsultation::URGENCY_PANTAU,
                'status' => DoctorConsultation::STATUS_SELESAI,
                'visit_type' => 'Tindak Lanjut',
                'scheduled_at' => now()->subDays(1),
                'complaint' => 'Kontrol bulu rontok ringan dan pemulihan kulit kering.',
                'doctor_notes' => 'Kondisi hidrasi baik, kulit bersih, tidak ditemukan lesi jamur baru.',
                'action_plan' => 'Lanjutkan nutrisi kulit & bulu serta sisir bulu minimal 2 hari sekali.',
                'recommended_product_id' => $royalCanin?->id,
                'recommended_dosage' => '55g/hari dibagi 2 porsi makan',
                'handled_at' => now()->subDays(1),
            ],
        ];

        foreach ($samples as $sample) {
            DoctorConsultation::firstOrCreate(
                ['queue_code' => $sample['queue_code']],
                $sample,
            );
        }

        if ($customer && ChatMessage::query()->where('user_id', $customer->id)->count() === 0) {
            ChatMessage::create([
                'user_id' => $customer->id,
                'role' => ChatMessage::ROLE_USER,
                'content' => 'Dok, kucing saya Mochi muntah kuning sejak tadi pagi dan terlihat lemas.',
            ]);
            ChatMessage::create([
                'user_id' => $customer->id,
                'role' => ChatMessage::ROLE_MODEL,
                'content' => "Muntah berulang disertai lemas berat perlu diwaspadai dehidrasi dan gangguan lambung akut. Segera bawa ke klinik atau UGD dokter hewan terdekat.\n\nTingkat urgensi: DARURAT",
            ]);
        }
    }
}
