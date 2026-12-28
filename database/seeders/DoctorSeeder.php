<?php

namespace Database\Seeders;

use App\Models\ChatMessage;
use App\Models\DoctorConsultation;
use App\Models\DoctorProfile;
use App\Models\Payment;
use App\Models\Pet;
use App\Models\PracticeSchedule;
use App\Models\Product;
use App\Models\Reservation;
use App\Models\User;
use App\Services\ConsultationBackfillService;
use App\Services\PracticeScheduleService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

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
                'practice_hours' => '08:00 – 13:00 WIB',
                'room_name' => PracticeSchedule::singleRoomName(),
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
                'practice_hours' => '13:30 – 19:00 WIB',
                'room_name' => PracticeSchedule::singleRoomName(),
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

        // Jadwal praktik terstruktur di 1 ruang pemeriksaan klinik (tanpa tabrakan jam antar dokter)
        if (Schema::hasTable('practice_schedules')) {
            $roomName = PracticeSchedule::singleRoomName();
            $slots = [
                // drh. Nadia Putri: shift pagi-siang (Senin - Sabtu)
                ['doctor_id' => $drNadia->id, 'day_of_week' => 1, 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'quota' => 10, 'notes' => 'Poli Pagi · Umum & Penyakit Dalam Kucing'],
                ['doctor_id' => $drNadia->id, 'day_of_week' => 2, 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'quota' => 10, 'notes' => 'Poli Pagi · Umum & Nutrisi Klinis'],
                ['doctor_id' => $drNadia->id, 'day_of_week' => 3, 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'quota' => 10, 'notes' => 'Poli Pagi · Pemeriksaan Rutin & Vaksinasi'],
                ['doctor_id' => $drNadia->id, 'day_of_week' => 4, 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'quota' => 10, 'notes' => 'Poli Pagi · Umum & Penyakit Dalam Kucing'],
                ['doctor_id' => $drNadia->id, 'day_of_week' => 5, 'start_time' => '08:00:00', 'end_time' => '13:00:00', 'quota' => 10, 'notes' => 'Poli Pagi · Konsultasi Steril & Gizi'],
                ['doctor_id' => $drNadia->id, 'day_of_week' => 6, 'start_time' => '08:00:00', 'end_time' => '12:00:00', 'quota' => 8, 'notes' => 'Poli Pagi Akhir Pekan'],

                // drh. Bagas Prakoso: shift siang-sore (Selasa - Minggu) di ruang klinik yang sama
                ['doctor_id' => $drBagas->id, 'day_of_week' => 2, 'start_time' => '13:30:00', 'end_time' => '19:00:00', 'quota' => 10, 'notes' => 'Shift Siang-Sore · Kulit, Telinga & Bedah Minor'],
                ['doctor_id' => $drBagas->id, 'day_of_week' => 3, 'start_time' => '13:30:00', 'end_time' => '19:00:00', 'quota' => 10, 'notes' => 'Shift Siang-Sore · Dermatologi Anjing & Kucing'],
                ['doctor_id' => $drBagas->id, 'day_of_week' => 4, 'start_time' => '13:30:00', 'end_time' => '19:00:00', 'quota' => 10, 'notes' => 'Shift Siang-Sore · Vaksinasi & Rawat Luka'],
                ['doctor_id' => $drBagas->id, 'day_of_week' => 5, 'start_time' => '13:30:00', 'end_time' => '19:00:00', 'quota' => 10, 'notes' => 'Shift Siang-Sore · Pemeriksaan Anjing & Kucing'],
                ['doctor_id' => $drBagas->id, 'day_of_week' => 6, 'start_time' => '13:00:00', 'end_time' => '18:00:00', 'quota' => 10, 'notes' => 'Shift Siang Akhir Pekan'],
                ['doctor_id' => $drBagas->id, 'day_of_week' => 7, 'start_time' => '09:00:00', 'end_time' => '15:00:00', 'quota' => 8, 'notes' => 'Praktik Hari Minggu · Umum'],
            ];

            foreach ($slots as $slot) {
                PracticeSchedule::updateOrCreate(
                    [
                        'doctor_id' => $slot['doctor_id'],
                        'day_of_week' => $slot['day_of_week'],
                        'start_time' => $slot['start_time'],
                    ],
                    [
                        'end_time' => $slot['end_time'],
                        'room_name' => $roomName,
                        'quota' => $slot['quota'],
                        'is_active' => true,
                        'notes' => $slot['notes'],
                    ],
                );
            }

            $scheduleSync = app(PracticeScheduleService::class);
            $scheduleSync->syncDoctorProfileSummary($drNadia);
            $scheduleSync->syncDoctorProfileSummary($drBagas);
        }

        // Data contoh hewan peliharaan milik akun customer demo
        if ($customer && Schema::hasTable('pets') && Pet::query()->where('user_id', $customer->id)->count() === 0) {
            Pet::create([
                'user_id' => $customer->id,
                'name' => 'Mochi',
                'species' => 'Kucing',
                'breed' => 'Persian Medium',
                'gender' => 'Betina',
                'color_markings' => 'Putih Krim',
                'birth_date' => now()->subYears(2)->subMonths(2)->toDateString(),
                'age_text' => '2 tahun 2 bulan',
                'weight_kg' => 3.80,
                'is_sterilized' => true,
                'microchip_number' => null,
                'vaccination_status' => 'lengkap',
                'vaccine_history' => 'FVRCP booster & Rabies (Mei 2026)',
                'allergies' => 'Sensitif pakan tinggi pewarna & protein ayam mentah',
                'medical_notes' => 'Nafsu makan baik, rutin obat cacing tiap 3 bulan.',
            ]);

            Pet::create([
                'user_id' => $customer->id,
                'name' => 'Bruno',
                'species' => 'Anjing',
                'breed' => 'Golden Retriever Mix',
                'gender' => 'Jantan',
                'color_markings' => 'Cokelat Emas',
                'birth_date' => now()->subYears(3)->subMonths(1)->toDateString(),
                'age_text' => '3 tahun 1 bulan',
                'weight_kg' => 18.50,
                'is_sterilized' => false,
                'microchip_number' => 'ID-900118002410992',
                'vaccination_status' => 'sebagian',
                'vaccine_history' => 'DHPP lengkap, jadwal booster Rabies bulan depan',
                'allergies' => 'Alergi gigitan kutu / pinjal pada pangkal ekor',
                'medical_notes' => 'Aktif, rutin mandi shampo anti-kutu terapeutik.',
            ]);
        }

        // Backfill relasi pet_id dan pesan awal konsultasi secara idempoten
        app(ConsultationBackfillService::class)->backfill();

        // Contoh reservasi klinik + DP lunas dengan QR Code check-in
        if ($customer && Schema::hasTable('reservations') && Reservation::query()->count() === 0) {
            $mochi = Pet::query()->where('user_id', $customer->id)->where('name', 'Mochi')->first();
            $bruno = Pet::query()->where('user_id', $customer->id)->where('name', 'Bruno')->first();
            $nadiaSlot = PracticeSchedule::query()->where('doctor_id', $drNadia->id)->where('is_active', true)->first();
            $bagasSlot = PracticeSchedule::query()->where('doctor_id', $drBagas->id)->where('is_active', true)->first();

            if ($mochi && $nadiaSlot) {
                $rsvConfirmed = Reservation::create([
                    'reservation_code' => 'RSV-DEMO-001',
                    'customer_id' => $customer->id,
                    'pet_id' => $mochi->id,
                    'doctor_id' => $drNadia->id,
                    'schedule_id' => $nadiaSlot->id,
                    'scheduled_at' => now()->addDay()->setTime(9, 0),
                    'complaint_summary' => 'Kontrol nafsu makan & evaluasi bulu Mochi.',
                    'status' => Reservation::STATUS_CONFIRMED,
                    'dp_amount' => 50000,
                    'total_fee' => 150000,
                    'qr_token' => 'CCQR-DEMO-MOCHI-01',
                    'qr_issued_at' => now()->subHour(),
                    'dp_paid_at' => now()->subHour(),
                    'confirmed_at' => now()->subHour(),
                    'status_updated_at' => now()->subHour(),
                ]);

                Payment::create([
                    'payment_code' => 'PAY-DEMO-DP01',
                    'reservation_id' => $rsvConfirmed->id,
                    'customer_id' => $customer->id,
                    'type' => Payment::TYPE_DP,
                    'amount' => 50000,
                    'payment_channel' => 'QRIS',
                    'midtrans_order_id' => 'DP-RSV-DEMO-001',
                    'status' => Payment::STATUS_PAID,
                    'paid_at' => now()->subHour(),
                    'status_updated_at' => now()->subHour(),
                ]);
            }

            if ($bruno && $bagasSlot) {
                $rsvPending = Reservation::create([
                    'reservation_code' => 'RSV-DEMO-002',
                    'customer_id' => $customer->id,
                    'pet_id' => $bruno->id,
                    'doctor_id' => $drBagas->id,
                    'schedule_id' => $bagasSlot->id,
                    'scheduled_at' => now()->addDays(2)->setTime(14, 0),
                    'complaint_summary' => 'Pemeriksaan kulit dan telinga kanan Bruno.',
                    'status' => Reservation::STATUS_PENDING_DP,
                    'dp_amount' => 50000,
                    'total_fee' => 150000,
                    'qr_token' => null,
                    'status_updated_at' => now()->subMinutes(20),
                ]);

                Payment::create([
                    'payment_code' => 'PAY-DEMO-DP02',
                    'reservation_id' => $rsvPending->id,
                    'customer_id' => $customer->id,
                    'type' => Payment::TYPE_DP,
                    'amount' => 50000,
                    'midtrans_order_id' => 'DP-RSV-DEMO-002',
                    'status' => Payment::STATUS_PENDING,
                    'status_updated_at' => now()->subMinutes(20),
                ]);
            }
        }
    }
}
