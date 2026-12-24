<?php

namespace App\Console\Commands;

use App\Services\ModerationService;
use Illuminate\Console\Command;

class ExpireListings extends Command
{
    protected $signature = 'plexa:expire-listings';

    protected $description = 'Mark approved listings past their end date, deadline or event date as expired';

    public function handle(ModerationService $moderation): int
    {
        $count = $moderation->expireDueListings();
        $this->info("Expired {$count} listing(s).");

        return self::SUCCESS;
    }
}
