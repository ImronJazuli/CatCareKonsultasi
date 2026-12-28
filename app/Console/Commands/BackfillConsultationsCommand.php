<?php

namespace App\Console\Commands;

use App\Services\ConsultationBackfillService;
use Illuminate\Console\Command;

class BackfillConsultationsCommand extends Command
{
    protected $signature = 'catcare:backfill-consultations';

    protected $description = 'Tautkan data konsultasi lama ke tabel pets dan consultation_messages secara idempoten.';

    public function handle(ConsultationBackfillService $service): int
    {
        $result = $service->backfill();

        $this->info(sprintf(
            'Backfill selesai: %d hewan ditautkan, %d pesan awal dibuat.',
            $result['linked_pets'],
            $result['seeded_messages'],
        ));

        return self::SUCCESS;
    }
}
