<?php

namespace App\Console\Commands;

use App\Jobs\SendStudentTelegramMessage;
use App\Models\User;
use App\Services\LearningActivityService;
use App\Services\ReviewService;
use Illuminate\Console\Command;

class SendDailyLearningReminders extends Command
{
    /**
     * @var string
     */
    protected $signature = 'reminders:daily';

    /**
     * @var string
     */
    protected $description = "Telegram'ni ulagan o'quvchilarga takrorlash va streak haqida kunlik eslatma";

    public function handle(ReviewService $reviews, LearningActivityService $activity): int
    {
        $sent = 0;

        User::role('student')
            ->whereNotNull('telegram_chat_id')
            ->select('id')
            ->chunkById(200, function ($students) use ($reviews, $activity, &$sent) {
                foreach ($students as $student) {
                    $text = $this->messageFor($reviews->dueCount($student->id), $activity->summary($student->id));

                    if ($text !== null) {
                        SendStudentTelegramMessage::dispatch($student->id, $text);
                        $sent++;
                    }
                }
            });

        $this->info("{$sent} ta eslatma yuborildi.");

        return self::SUCCESS;
    }

    /**
     * @param  array{today: int, goal: int, goalReached: bool, streak: int}  $summary
     */
    protected function messageFor(int $dueReviews, array $summary): ?string
    {
        $lines = [];

        if (! $summary['goalReached'] && $summary['streak'] > 0) {
            $lines[] = __('🔥 :days kunlik seriyangiz uzilmasin! Bugun yana :left ta savol yeching.', [
                'days' => $summary['streak'],
                'left' => $summary['goal'] - $summary['today'],
            ]);
        }

        if ($dueReviews > 0) {
            $lines[] = __('🔁 :count ta xato savolingiz takrorlashni kutmoqda.', ['count' => $dueReviews]);
        }

        if ($lines === []) {
            return null;
        }

        return implode("\n", $lines)."\n\n".route('student-review.index');
    }
}
