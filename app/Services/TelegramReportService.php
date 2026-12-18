<?php

namespace App\Services;

use App\Enums\FeedbackStatus;
use App\Enums\SuggestionStatus;
use App\Models\AllAccessPlan;
use App\Models\Book;
use App\Models\ClickTransaction;
use App\Models\DtmTest;
use App\Models\Feedback;
use App\Models\GamePlan;
use App\Models\GroupPlan;
use App\Models\LanguageExamTest;
use App\Models\Section;
use App\Models\SertifikatTest;
use App\Models\Suggestion;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Telegram bot xabarlari matnini (HTML parse_mode) tayyorlaydi.
 */
class TelegramReportService
{
    /** @var array<class-string, string> */
    protected const PURCHASABLE_LABELS = [
        Section::class => "Bo'lim",
        Book::class => 'Kitob',
        DtmTest::class => 'DTM test',
        SertifikatTest::class => 'Sertifikat test',
        LanguageExamTest::class => 'Til imtihoni',
        User::class => "O'qituvchi obunasi",
        GroupPlan::class => 'Guruh tarifi',
        GamePlan::class => 'Qiziqarli darslar obunasi',
        AllAccessPlan::class => 'Premium paket',
    ];

    public function __construct(
        protected AdminStatisticsService $statistics,
        protected TrafficReportService $traffic,
    ) {}

    public function overview(): string
    {
        $stats = $this->statistics->overview();

        $paid = ClickTransaction::where('status', 'paid');
        $paidToday = (clone $paid)->where('updated_at', '>=', today());
        $paidMonth = (clone $paid)->where('updated_at', '>=', now()->startOfMonth());

        $pendingFeedback = Feedback::where('status', FeedbackStatus::Pending)->count();
        $newSuggestions = Suggestion::where('status', SuggestionStatus::New)->count();

        return implode("\n", [
            '📊 <b>DarsQil statistikasi</b>',
            '<i>'.now()->format('d.m.Y H:i').'</i>',
            '',
            '👥 <b>Foydalanuvchilar</b>',
            'Jami: <b>'.$this->number(User::count()).'</b>',
            "O'qituvchilar: ".$this->number($stats['teachers_count']),
            "O'quvchilar: ".$this->number($stats['students_count']),
            'OTM hisoblari: '.$this->number(User::whereNotNull('university_id')->count()),
            'Bugun yangi: <b>'.$this->number(User::where('created_at', '>=', today())->count()).'</b>',
            'Oxirgi 7 kun: '.$this->number(User::where('created_at', '>=', now()->subDays(7))->count()),
            'Oxirgi 30 kun: '.$this->number(User::where('created_at', '>=', now()->subDays(30))->count()),
            '',
            "💳 <b>Click to'lovlari</b>",
            'Bugun: <b>'.$this->money($paidToday->sum('amount')).'</b> ('.$paidToday->count().' ta)',
            'Shu oy: '.$this->money($paidMonth->sum('amount')).' ('.$paidMonth->count().' ta)',
            'Jami: '.$this->money($paid->sum('amount')).' ('.$paid->count().' ta)',
            '',
            '🛒 <b>Xaridlar</b>',
            'Soni: '.$this->number($stats['purchases_count']),
            'Umumiy tushum: '.$this->money($stats['gross_revenue']),
            "O'qituvchilarga: ".$this->money($stats['teacher_payouts']),
            'Click xizmati: '.$this->money($stats['click_fee']),
            'Soliq: '.$this->money($stats['tax']),
            'Platforma foydasi: <b>'.$this->money($stats['platform_profit']).'</b>',
            '',
            '📚 <b>Kontent</b>',
            'Video darslar: '.$this->number($stats['lessons_count']),
            'Testlar: '.$this->number($stats['tests_count']),
            'Kitoblar: '.$this->number($stats['books_count']),
            '',
            "💬 Ko'rib chiqilmagan fikrlar: <b>{$pendingFeedback}</b>",
            "💡 Yangi taklif/kamchiliklar: <b>{$newSuggestions}</b>",
        ]);
    }

    /**
     * Mehmonlar trafigi: bugun va oxirgi 7 kun — manbalar, kirish va chiqish sahifalari.
     */
    public function traffic(): string
    {
        $today = $this->traffic->summary(1, 5);
        $week = $this->traffic->summary(7, 5);

        $lines = [
            '📈 <b>Trafik</b> (mehmonlar)',
            '<i>'.now()->format('d.m.Y H:i').'</i>',
            '',
            'Bugun: <b>'.$this->number($today['visits']).'</b> tashrif, <b>'.$this->number($today['registered'])."</b> ta ro'yxatdan o'tdi",
            '',
            '<b>Oxirgi 7 kun</b>',
            'Tashriflar: <b>'.$this->number($week['visits']).'</b>',
            "\"Ro'yxatdan o'tish\"ni ochgan: ".$this->number($week['reached_register']),
            "Ro'yxatdan o'tgan: <b>".$this->number($week['registered']).'</b> ('.$week['conversion'].'%)',
            "Ro'yxatdan o'tmay ketgan: ".$this->number($week['left']),
        ];

        array_push($lines, '', '📲 <b>Platformalar havolasidan</b>');
        foreach ($this->traffic->platforms(7) as $row) {
            $lines[] = $row['name'].' — '.$this->number($row['people']).' odam, '.$this->number($row['registered'])." ro'yxat";
        }

        $converted = fn (array $row): string => $this->number($row['visits']).' tashrif, '.$this->number($row['registered'])." ro'yxat";

        $sections = [
            ['🔗 <b>Qayerdan kelishyapti</b>', $week['sources'], $converted],
            ['🚪 <b>Birinchi sahifa</b>', $week['landings'], $converted],
            ["🏃 <b>Qayerda ro'yxatdan o'tmay ketishyapti</b>", $week['exits'], fn (array $row): string => $this->number($row['visits']).' ('.$row['share'].'%)'],
        ];

        foreach ($sections as [$title, $rows, $describe]) {
            if ($rows === []) {
                continue;
            }

            array_push($lines, '', $title);

            foreach ($rows as $index => $row) {
                $lines[] = ($index + 1).'. '.$this->escape(Str::limit($row['name'], 60)).' — '.$describe($row);
            }
        }

        return implode("\n", $lines);
    }

    public function latestUsers(int $limit = 15): string
    {
        $users = User::with('roles')->latest()->limit($limit)->get();

        if ($users->isEmpty()) {
            return "Hozircha foydalanuvchilar yo'q.";
        }

        $lines = ["👥 <b>Oxirgi {$users->count()} ta ro'yxatdan o'tganlar</b>", ''];

        foreach ($users as $index => $user) {
            $lines[] = ($index + 1).'. <b>'.$this->escape($user->name).'</b> — '.$this->roleLabel($user);
            $lines[] = '    '.$this->escape($user->email).' · '.$user->created_at?->format('d.m.Y H:i');
        }

        $lines[] = '';
        $lines[] = 'Jami: <b>'.$this->number(User::count()).'</b> ta foydalanuvchi';

        return implode("\n", $lines);
    }

    public function latestPayments(int $limit = 15): string
    {
        $transactions = ClickTransaction::with(['user', 'purchasable'])
            ->where('status', 'paid')
            ->latest('updated_at')
            ->limit($limit)
            ->get();

        if ($transactions->isEmpty()) {
            return "Hozircha muvaffaqiyatli to'lovlar yo'q.";
        }

        $lines = ["💳 <b>Oxirgi {$transactions->count()} ta to'lov</b>", ''];

        foreach ($transactions as $index => $transaction) {
            $lines[] = ($index + 1).'. <b>'.$this->money($transaction->amount).'</b> — '.$this->escape($this->paymentSubject($transaction));
            $lines[] = '    '.$this->escape($transaction->user?->name ?? "Noma'lum").' · '.$transaction->updated_at?->format('d.m.Y H:i');
        }

        $lines[] = '';
        $lines[] = 'Bugungi tushum: <b>'.$this->money(ClickTransaction::where('status', 'paid')->where('updated_at', '>=', today())->sum('amount')).'</b>';

        return implode("\n", $lines);
    }

    public function newUserNotice(User $user): string
    {
        return implode("\n", [
            "🆕 <b>Yangi foydalanuvchi ro'yxatdan o'tdi</b>",
            '',
            'Ism: <b>'.$this->escape($user->name).'</b>',
            'Email: '.$this->escape($user->email),
            'Turi: '.$this->roleLabel($user),
            'Vaqt: '.$user->created_at?->format('d.m.Y H:i'),
            '',
            'Jami foydalanuvchilar: <b>'.$this->number(User::count()).'</b>',
        ]);
    }

    public function newPaymentNotice(ClickTransaction $transaction): string
    {
        $transaction->loadMissing(['user', 'purchasable']);

        return implode("\n", [
            "💰 <b>Yangi to'lov</b>",
            '',
            'Summa: <b>'.$this->money($transaction->amount).'</b>',
            'Nima uchun: '.$this->escape($this->paymentSubject($transaction)),
            "To'lovchi: ".$this->escape($transaction->user?->name ?? "Noma'lum"),
            'Vaqt: '.now()->format('d.m.Y H:i'),
        ]);
    }

    public function latestSuggestions(int $limit = 10): string
    {
        $suggestions = Suggestion::with('user.roles')->latest()->limit($limit)->get();

        if ($suggestions->isEmpty()) {
            return "Hozircha taklif yoki kamchilik haqida xabarlar yo'q.";
        }

        $lines = ["💡 <b>Oxirgi {$suggestions->count()} ta taklif/kamchilik</b>", ''];

        foreach ($suggestions as $index => $suggestion) {
            $lines[] = ($index + 1).'. '.$suggestion->type->emoji().' <b>'.$suggestion->type->label().'</b> · '.$suggestion->status->label();
            $lines[] = '    '.$this->escape($suggestion->user?->name ?? "Noma'lum").($suggestion->user ? ' ('.$this->roleLabel($suggestion->user).')' : '').' · '.$suggestion->created_at?->format('d.m.Y H:i');
            $lines[] = '    <i>'.$this->escape(Str::limit($suggestion->message, 300)).'</i>';
            $lines[] = '';
        }

        $lines[] = 'Yangi (ko\'rilmagan): <b>'.$this->number(Suggestion::where('status', SuggestionStatus::New)->count()).'</b>';

        return implode("\n", $lines);
    }

    public function newSuggestionNotice(Suggestion $suggestion): string
    {
        $suggestion->loadMissing('user.roles');
        $user = $suggestion->user;

        return implode("\n", array_filter([
            $suggestion->type->emoji().' <b>Yangi xabar: '.$suggestion->type->label().'</b>',
            '',
            'Kimdan: <b>'.$this->escape($user?->name ?? "Noma'lum").'</b>'.($user ? ' ('.$this->roleLabel($user).')' : ''),
            $user ? 'Email: '.$this->escape($user->email) : null,
            $suggestion->page_url ? 'Sahifa: '.$this->escape($suggestion->page_url) : null,
            'Vaqt: '.$suggestion->created_at?->format('d.m.Y H:i'),
            '',
            $this->escape(Str::limit($suggestion->message, 3000)),
        ], fn (?string $line) => $line !== null));
    }

    protected function paymentSubject(ClickTransaction $transaction): string
    {
        return match ($transaction->type) {
            'topup' => "Hisobni to'ldirish",
            'external' => 'Tashqi loyiha: '.($transaction->description ?: "to'lov"),
            default => $this->purchasableLabel($transaction->purchasable_type, $transaction->purchasable),
        };
    }

    protected function purchasableLabel(?string $type, ?Model $purchasable): string
    {
        $label = self::PURCHASABLE_LABELS[$type] ?? 'Xarid';
        $title = $purchasable?->title ?? $purchasable?->name;

        return $title ? "{$label}: {$title}" : $label;
    }

    protected function roleLabel(User $user): string
    {
        if ($user->isUniversityUser()) {
            return 'OTM';
        }

        return match ($user->roles->first()?->name) {
            'teacher' => "O'qituvchi",
            'student' => "O'quvchi",
            'admin' => 'Admin',
            default => 'Rol tanlanmagan',
        };
    }

    /**
     * Telegram HTML rejimi uchun faqat <, > va & belgilarini ekranlaydi.
     */
    protected function escape(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_NOQUOTES, 'UTF-8');
    }

    protected function money(float|int|string|null $amount): string
    {
        return $this->number($amount)." so'm";
    }

    protected function number(float|int|string|null $value): string
    {
        return number_format((float) $value, 0, '.', ' ');
    }
}
