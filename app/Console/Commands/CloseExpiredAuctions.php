<?php

namespace App\Console\Commands;

use App\Services\AuctionService;
use Illuminate\Console\Command;

class CloseExpiredAuctions extends Command
{
    protected $signature = 'auctions:close-expired';

    protected $description = 'Tutup lelang yang waktunya habis dan terbitkan sertifikat keaslian';

    public function handle(AuctionService $service): int
    {
        $this->info($service->closeExpired() . ' lelang ditutup.');

        return self::SUCCESS;
    }
}
