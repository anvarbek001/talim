<?php

use App\Models\Visit;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Shared hostinglarda doimiy ishlaydigan `queue:work` jarayonini ushlab turish
// imkoni bo'lmaydi (masalan aHost'da). Shuning uchun navbatni doimiy worker
// o'rniga har daqiqada ishga tushadigan scheduler orqali qayta-qayta bo'shatib
// turamiz — guruh taklifnomalari (GroupInviteNotification) va YouTube'ga video
// yuklash (UploadLessonVideoToYoutube) shu tarzda ishlaydi. Buning uchun
// hosting cPanel'da FAQAT bitta cron kerak:
//   * * * * * php /home/.../artisan schedule:run >> /dev/null 2>&1
//
// QUEUE_CONNECTION=failover bo'lsa (Redis + database), ikkala navbat ham
// bo'shatiladi: Redis ishlamay qolgan paytda bazaga tushgan ishlar ham bajariladi.
$queueConnections = config('queue.default') === 'failover'
    ? array_values(array_diff((array) config('queue.connections.failover.connections'), ['sync', 'deferred', 'background']))
    : [config('queue.default')];
$maxSeconds = intdiv(55, max(count($queueConnections), 1));

foreach ($queueConnections as $queueConnection) {
    Schedule::command("queue:work {$queueConnection} --stop-when-empty --max-time={$maxSeconds}")
        ->everyMinute()
        ->withoutOverlapping();
}

// Eski tashrif yozuvlari (Visit::KEEP_DAYS) bazada to'planib qolmasin.
Schedule::command('model:prune', ['--model' => [Visit::class]])->daily();

// Qidiruv indeksi model saqlanganda yangilanadi; kechasi to'liq qayta qurish
// ommaviy (hodisasiz) o'zgarishlarni ham qamrab oladi.
Schedule::command('search:reindex')->dailyAt('03:30')->withoutOverlapping();

// O'quvchilarga Telegram eslatmalari: vazifa muddati (har soatda tekshiriladi)
// va kechki takrorlash/streak eslatmasi.
Schedule::command('reminders:assignments')->hourly()->withoutOverlapping();
Schedule::command('reminders:daily')->dailyAt('19:00')->withoutOverlapping();
