<?php

namespace App\Console\Commands;

use App\Services\GroupAssignmentService;
use Illuminate\Console\Command;

class SendAssignmentReminders extends Command
{
    /**
     * @var string
     */
    protected $signature = 'reminders:assignments';

    /**
     * @var string
     */
    protected $description = "Muddati 24 soat ichida tugaydigan guruh vazifalarini topshirmagan o'quvchilarga Telegram eslatmasi";

    public function handle(GroupAssignmentService $assignments): int
    {
        $this->info($assignments->sendDueReminders().' ta eslatma yuborildi.');

        return self::SUCCESS;
    }
}
