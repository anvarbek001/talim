<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Contracts\Purchasable;
use App\Contracts\Subscribable;
use App\Models\Concerns\IsPurchasable;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Passport\Contracts\OAuthenticatable;
use Laravel\Passport\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

/**
 * A teacher's own `purchases()` (via IsPurchasable) are the students
 * subscribed *to them* — buying full monthly access to all of the
 * teacher's sections and books at once (see PurchaseService).
 */
class User extends Authenticatable implements OAuthenticatable, Purchasable, Subscribable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, HasRoles, IsPurchasable, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'bio',
        'teaching_subject',
        'experience_years',
        'telegram_url',
        'instagram_url',
        'youtube_url',
        'subscription_price',
        'google_id',
        'university_id',
        'current_device_token',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'claude_api_key',
        'telegram_chat_id',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'balance' => 'integer',
            'claude_api_key' => 'encrypted',
            'claude_connected_at' => 'datetime',
            'ai_trial_used_at' => 'datetime',
            'password_set_at' => 'datetime',
            'experience_years' => 'integer',
            'telegram_chat_id' => 'integer',
        ];
    }

    /**
     * Parol har o'zgarganda "parol o'rnatilgan" deb belgilanadi. Google orqali yaratilgan
     * hisobda tasodifiy parol bor — u yerda belgi keyin olib tashlanadi (GoogleAuthController).
     */
    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->isDirty('password')) {
                $user->password_set_at = now();
            }
        });
    }

    /**
     * Foydalanuvchi o'zi parol o'rnatganmi. Google orqali kirganlarda parol yo'q —
     * "Sozlamalar"da joriy parol so'ralmaydi, "Parol o'rnatish" ko'rsatiladi.
     */
    public function hasPassword(): bool
    {
        return $this->password_set_at !== null;
    }

    /**
     * O'qituvchining ommaviy sahifadagi ijtimoiy tarmoq havolalari (bo'shlari olib tashlangan).
     *
     * @return array<string, string>
     */
    public function socialLinks(): array
    {
        return array_filter([
            'telegram' => $this->telegram_url,
            'instagram' => $this->instagram_url,
            'youtube' => $this->youtube_url,
        ]);
    }

    public function payoutRequests(): HasMany
    {
        return $this->hasMany(PayoutRequest::class, 'teacher_id');
    }

    /**
     * Foydalanuvchi o'z Claude API kalitini ulaganmi. Ulagan bo'lsa SI funksiyalari
     * uning kaliti orqali ishlaydi — platforma premiumi va limitlari talab qilinmaydi.
     */
    public function hasOwnClaudeKey(): bool
    {
        return config('features.claude_connect_enabled') && filled($this->claude_api_key);
    }

    /**
     * SI funksiyalaridan foydalana oladimi:
     *  - admin SI'ni hamma uchun yoqqan bo'lsa (Setting::aiEnabled) — hamma;
     *  - aks holda faqat obunachilar: Premium paketi faol o'qituvchi yoki kamida
     *    bitta o'qituvchi obunasi faol o'quvchi. Admin har doim foydalana oladi.
     * O'z Claude kalitini ulagan foydalanuvchi uchun bu shartlar talab qilinmaydi.
     */
    public function canUseAi(): bool
    {
        return $this->hasOwnClaudeKey()
            || $this->hasRole('admin')
            || (Setting::aiEnabled() && ($this->hasAiTrialLeft() || $this->hasSubscriberAiAccess()));
    }

    /**
     * Obunasiz foydalanuvchi SI'ni bir marta bepul sinab ko'rishi mumkin
     * (admin SI'ni yoqqan bo'lsa). Sinovdan keyin Premium taklif qilinadi.
     */
    public function hasAiTrialLeft(): bool
    {
        return $this->ai_trial_used_at === null;
    }

    /**
     * SI hozir faqat bepul sinov hisobidan ochiqmi (obuna yo'q, sinov ishlatilmagan).
     */
    public function isOnAiTrial(): bool
    {
        return Setting::aiEnabled()
            && $this->hasAiTrialLeft()
            && ! $this->hasOwnClaudeKey()
            && ! $this->hasRole('admin')
            && ! $this->hasSubscriberAiAccess();
    }

    /**
     * Claude konnektori (claude.ai → DarsQil MCP) faqat Premium o'qituvchi,
     * obunasi faol o'quvchi va adminga ochiq. Bepul SI sinovi bunga kirmaydi.
     */
    public function canConnectClaude(): bool
    {
        return $this->hasRole('admin') || $this->hasSubscriberAiAccess();
    }

    /**
     * SI yoki Claude yopiq bo'lsa foydalanuvchini qayerga yo'naltirish kerak:
     * o'qituvchini Premium paketga, o'quvchini o'qituvchilar obunasiga.
     */
    public function aiUpgradeUrl(): string
    {
        return $this->hasRole('teacher')
            ? route('teacher-plans.index').'#premium'
            : route('student-teachers.index');
    }

    /**
     * SI faqat obunaga bonus: o'qituvchida amaldagi Premium paket, o'quvchida
     * kamida bitta o'qituvchining amaldagi obunasi. Obuna tugashi bilan SI ham yopiladi.
     */
    public function hasSubscriberAiAccess(): bool
    {
        if ($this->hasRole('teacher')) {
            return $this->hasAllAccess();
        }

        if ($this->isUniversityUser()) {
            return false;
        }

        return Purchase::where('user_id', $this->id)
            ->where('purchasable_type', self::class)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->exists();
    }

    public function sections(): HasMany
    {
        return $this->hasMany(Section::class);
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class);
    }

    public function lessons(): HasMany
    {
        return $this->hasMany(Lesson::class);
    }

    public function books(): HasMany
    {
        return $this->hasMany(Book::class);
    }

    public function topicTests(): HasMany
    {
        return $this->hasMany(TopicTest::class);
    }

    public function dtmTests(): HasMany
    {
        return $this->hasMany(DtmTest::class);
    }

    public function sertifikatTests(): HasMany
    {
        return $this->hasMany(SertifikatTest::class);
    }

    public function languageExamTests(): HasMany
    {
        return $this->hasMany(LanguageExamTest::class);
    }

    public function savedLessons(): BelongsToMany
    {
        return $this->belongsToMany(Lesson::class, 'saved_lessons')->withTimestamps();
    }

    public function testAttempts(): HasMany
    {
        return $this->hasMany(TestAttempt::class);
    }

    /**
     * O'qituvchi sifatida yaratgan guruhlari.
     */
    public function groupsAsTeacher(): HasMany
    {
        return $this->hasMany(Group::class, 'teacher_id');
    }

    /**
     * A'zo bo'lgan (o'quvchi sifatida qo'shilgan) guruhlari.
     */
    public function groups(): BelongsToMany
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot('joined_at')
            ->withTimestamps();
    }

    /**
     * O'qituvchining hozir faol guruh tarifi (GroupPlan) — eng oxirgi
     * muddati o'tmagan xaridi. Yo'q bo'lsa null (guruh yaratish taqiqlanadi).
     */
    public function activeGroupPlan(): ?GroupPlan
    {
        $purchase = Purchase::where('user_id', $this->id)
            ->where('purchasable_type', GroupPlan::class)
            ->latest()
            ->get()
            ->first(fn (Purchase $purchase) => $purchase->isActive());

        return $purchase?->purchasable;
    }

    /**
     * O'qituvchi resurslari sotilganda hisobiga tushgan daromadlar.
     */
    public function teacherEarnings(): HasMany
    {
        return $this->hasMany(TeacherEarning::class, 'teacher_id');
    }

    /**
     * Admin o'qituvchiga bergan pullar.
     */
    public function teacherPayouts(): HasMany
    {
        return $this->hasMany(TeacherPayout::class, 'teacher_id');
    }

    /**
     * "Qiziqarli darslar" obunasining amaldagi xaridi (muddati o'tmagan), yo'q bo'lsa null.
     */
    public function activeGamesSubscription(): ?Purchase
    {
        return Purchase::where('user_id', $this->id)
            ->where('purchasable_type', GamePlan::class)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->latest('expires_at')
            ->first();
    }

    /**
     * Pullik o'yinlardan foydalana oladimi. OTM hisoblari o'z bo'limida
     * ishlaydi va bu obunaga bog'lanmagan; o'qituvchiga faol obuna kerak.
     */
    public function canUsePremiumGames(): bool
    {
        return config('features.games_free_for_testing')
            || $this->isUniversityUser()
            || $this->activeGamesSubscription() !== null
            || $this->hasAllAccess();
    }

    /**
     * "Premium paket" (AllAccessPlan) ning amaldagi xaridi, yo'q bo'lsa null.
     */
    public function activeAllAccessPurchase(): ?Purchase
    {
        return Purchase::where('user_id', $this->id)
            ->where('purchasable_type', AllAccessPlan::class)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->latest('expires_at')
            ->first();
    }

    /**
     * Premium paket faolmi — barcha pullik o'qituvchi xizmatlari ochiq.
     */
    public function hasAllAccess(): bool
    {
        return $this->activeAllAccessPurchase() !== null;
    }

    /**
     * Bir so'rov davomida qayta hisoblanmasligi uchun (header har sahifada
     * ikki joyda ishlatadi).
     *
     * @var array{tier: string, label: string, icon: string}|false|null
     */
    protected array|false|null $subscriptionBadgeCache = null;

    /**
     * Headerdagi ism rangi va yonidagi yorliq — faol obunaga qarab:
     *  - o'qituvchi: Premium (tilla) › guruh tarifi (5/10/15) › o'yinlar obunasi;
     *  - o'quvchi: o'qituvchi(lar)ga faol obuna.
     * Obuna bo'lmasa null (ism odatiy rangda).
     *
     * @return array{tier: string, label: string, icon: string}|null
     */
    public function subscriptionBadge(): ?array
    {
        if ($this->subscriptionBadgeCache === null) {
            $this->subscriptionBadgeCache = $this->resolveSubscriptionBadge() ?? false;
        }

        return $this->subscriptionBadgeCache ?: null;
    }

    /**
     * @return array{tier: string, label: string, icon: string}|null
     */
    protected function resolveSubscriptionBadge(): ?array
    {
        if ($this->hasRole('admin') || $this->isUniversityUser()) {
            return null;
        }

        if ($this->hasRole('teacher')) {
            if ($this->hasAllAccess()) {
                return ['tier' => 'premium', 'label' => __('Premium'), 'icon' => 'bi-gem'];
            }

            $groupPlan = $this->activeGroupPlan();
            $hasGames = $this->activeGamesSubscription() !== null;

            if ($groupPlan) {
                $tier = match (true) {
                    $groupPlan->max_groups >= 15 => 'groups-xl',
                    $groupPlan->max_groups >= 10 => 'groups-lg',
                    default => 'groups',
                };
                $label = trans_choice(':count guruh', $groupPlan->max_groups);

                return [
                    'tier' => $tier,
                    'label' => $hasGames ? $label.' · '.__("O'yinlar") : $label,
                    'icon' => 'bi-camera-video-fill',
                ];
            }

            if ($hasGames) {
                return ['tier' => 'games', 'label' => __("O'yinlar"), 'icon' => 'bi-controller'];
            }

            return null;
        }

        $subscriptionCount = Purchase::where('user_id', $this->id)
            ->where('purchasable_type', self::class)
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->distinct()
            ->count('purchasable_id');

        if ($subscriptionCount === 0) {
            return null;
        }

        return [
            'tier' => $subscriptionCount > 1 ? 'student-plus' : 'student',
            'label' => $subscriptionCount > 1 ? trans_choice(':count ta obuna', $subscriptionCount) : __('Obunachi'),
            'icon' => 'bi-patch-check-fill',
        ];
    }

    /**
     * Tarif sotib olinmagan o'qituvchiga ham beriladigan bepul guruh soni —
     * shundan ko'p guruh kerak bo'lsa, tarif tanlashga taklif qilinadi.
     */
    public const FREE_GROUP_SLOTS = 2;

    /**
     * Joriy tarifga ko'ra necha nechta guruh ochish mumkin. Tarif sotib
     * olinmagan bo'lsa ham FREE_GROUP_SLOTS (2 ta) guruh bepul beriladi —
     * tarif sotib olingach, bepul son o'rniga tarifning o'zi qo'llanadi
     * (ustma-ust qo'shilmaydi, chunki tariflarning o'zi shuni hisobga olib
     * belgilangan). null — cheklov o'chirilgan (Setting::groupLimitsEnabled).
     */
    public function groupSlotLimit(): ?int
    {
        if (! Setting::groupLimitsEnabled()) {
            return null;
        }

        $planLimit = $this->activeGroupPlan()?->max_groups ?? self::FREE_GROUP_SLOTS;
        $bundleLimit = $this->activeAllAccessPurchase()?->purchasable?->max_groups ?? 0;

        // Guruh tarifi va Premium paket ikkalasi bo'lsa — kattasi amal qiladi.
        return max($planLimit, $bundleLimit);
    }

    /**
     * Hozir band bo'lgan joylar — o'chirilmagan (hali mavjud) guruhlar
     * soni. Guruh o'chirilsa, bu son kamayadi va joy o'zi bo'shaydi.
     */
    public function groupSlotsUsed(): int
    {
        return $this->groupsAsTeacher()->count();
    }

    /**
     * @var list<int>|null
     */
    protected ?array $openGroupIdsCache = null;

    /**
     * Hozirgi tarif bo'yicha ochiq turgan guruhlar — eng eskilaridan
     * groupSlotLimit() tasi. Obuna tugaganda ortiqcha guruhlar o'chirilmaydi,
     * faqat qulflanadi; obuna yangilansa yoki guruh o'chirilsa, navbatdagisi
     * o'zi ochiladi.
     *
     * @return list<int>
     */
    public function openGroupIds(): array
    {
        return $this->openGroupIdsCache ??= $this->groupsAsTeacher()
            ->orderBy('id')
            ->limit($this->groupSlotLimit())
            ->pluck('id')
            ->map(fn ($id): int => (int) $id)
            ->all();
    }

    public function hasFreeGroupSlot(): bool
    {
        $limit = $this->groupSlotLimit();

        return $limit === null || $this->groupSlotsUsed() < $limit;
    }

    /**
     * Purchasable::price — reused by IsPurchasable (isFree/isPurchasedBy)
     * and PurchaseService when a student subscribes to this teacher.
     */
    protected function price(): Attribute
    {
        return Attribute::make(get: fn () => (int) $this->subscription_price);
    }

    /**
     * Lets views that render any Purchasable generically (locked paywall,
     * payment history, admin purchases) show a name for a teacher
     * subscription the same way they show a Section/Book title.
     */
    protected function title(): Attribute
    {
        return Attribute::make(get: fn () => $this->name);
    }

    /**
     * O'qituvchining ochiq sahifasi manzili uchun: "12-anvarbek-ergashev".
     */
    public function publicSlug(): string
    {
        return $this->id.'-'.Science::slugify((string) $this->name);
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar ? asset('storage/'.$this->avatar) : null;
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');
    }

    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function guruhs()
    {
        return $this->hasMany(Guruh::class);
    }

    public function students()
    {
        return $this->hasMany(Student::class);
    }

    public function fans()
    {
        return $this->hasMany(Fan::class);
    }

    public function darses()
    {
        return $this->hasMany(Dars::class);
    }

    public function bahos()
    {
        return $this->hasMany(Baho::class);
    }

    /**
     * OTM (universitet) hisobi — "OTMlar uchun" bo'limiga tegishli, o'qituvchi
     * va o'quvchilar bo'limiga kira olmaydi (qarang: EnsureUserIsUniversity).
     */
    /**
     * O'quvchining boshlangan, lekin hali yakunlanmagan testi (eng oxirgisi) —
     * boshqa sahifalarda "davom etayotgan test" banneri uchun.
     */
    public function activeTestAttempt(): ?TestAttempt
    {
        return TestAttempt::where('user_id', $this->id)
            ->where('status', 'in_progress')
            ->with('testable')
            ->latest('started_at')
            ->get()
            ->first(fn (TestAttempt $attempt) => $attempt->testable !== null);
    }

    public function isUniversityUser(): bool
    {
        return $this->university_id !== null;
    }

    /**
     * Platforma hisobida o'quvchi/o'qituvchi/nazoratchi/admin rollaridan hech biri yo'q.
     * OTM hisoblari o'z bo'limida ishlaydi va bu rollarni talab qilmaydi.
     */
    public function needsRole(): bool
    {
        return ! $this->isUniversityUser() && ! $this->hasAnyRole(['student', 'teacher', 'inspector', 'admin']);
    }

    /**
     * Foydalanuvchining "uy" sahifasi (kabineti) — kirgandan keyin va
     * o'ziga tegishli bo'lmagan sahifaga kirganda shu yerga yuboriladi.
     */
    public function homeRouteName(): string
    {
        return match (true) {
            $this->isUniversityUser() => 'universities.index',
            $this->hasRole('admin') => 'admin.dashboard',
            $this->hasRole('student') => 'student_dashboard',
            $this->hasAnyRole(['teacher', 'inspector']) => 'dashboard',
            default => 'role.choose',
        };
    }

    public function canViewUniversity(): bool
    {
        if (! $this->university_id) {
            return false;
        }

        $allowed = array_map('mb_strtolower', config('university.allowed_emails', []));

        return in_array(mb_strtolower(trim($this->email)), $allowed, true);
    }

    public function anagrammas()
    {
        return $this->hasMany(Anagramma::class);
    }
}
