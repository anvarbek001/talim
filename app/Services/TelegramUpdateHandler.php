<?php

namespace App\Services;

use App\Models\TelegramAdminChat;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Telegram'dan kelgan bitta update'ni (xabarni) qayta ishlaydi.
 *
 * Kirish oqimi: /login → email → parol. Parol xabari darhol chatdan
 * o'chiriladi; faqat "admin" roli bor hisob bilan kirish mumkin.
 */
class TelegramUpdateHandler
{
    public const BUTTON_STATS = '📊 Statistika';

    public const BUTTON_TRAFFIC = '📈 Trafik';

    public const BUTTON_USERS = '👥 Foydalanuvchilar';

    public const BUTTON_PAYMENTS = "💳 To'lovlar";

    public const BUTTON_SUGGESTIONS = '💡 Takliflar';

    public const BUTTON_NOTIFICATIONS = '🔔 Xabarnomalar';

    public const BUTTON_LOGOUT = '🚪 Chiqish';

    protected const LOGIN_STATE_TTL = 300;

    protected const MAX_LOGIN_ATTEMPTS = 5;

    public function __construct(
        protected TelegramBotService $bot,
        protected TelegramReportService $reports,
        protected TelegramLinkService $links,
    ) {}

    /**
     * @param  array<string, mixed>  $update
     */
    public function handle(array $update): void
    {
        $message = $update['message'] ?? null;

        if (! is_array($message) || ($message['chat']['type'] ?? null) !== 'private') {
            return;
        }

        $chatId = (int) $message['chat']['id'];
        $messageId = (int) ($message['message_id'] ?? 0);
        $text = trim((string) ($message['text'] ?? ''));
        $username = $message['from']['username'] ?? null;

        if ($text === '') {
            return;
        }

        if (preg_match('/^\/start\s+'.TelegramLinkService::START_PREFIX.'([A-Za-z0-9]{32})$/', $text, $matches)) {
            $this->linkAccount($chatId, $matches[1]);

            return;
        }

        $command = Str::before(Str::lower($text), '@');

        if ($command === '/stop' && ! $this->authorizedChat($chatId)) {
            $this->bot->sendMessage($chatId, $this->links->unlinkChat($chatId)
                ? "🔕 Eslatmalar o'chirildi. Qayta ulash uchun saytdagi \"Telegram'ni ulash\" tugmasini bosing."
                : 'Bu chat hech qaysi hisobga ulanmagan.', $this->removeKeyboard());

            return;
        }

        $isLinkedStudentStart = $command === '/start' && $this->links->userForChat($chatId) !== null;

        if (in_array($command, ['/start', '/login'], true) && ! $isLinkedStudentStart && ! $this->authorizedChat($chatId)) {
            $this->startLogin($chatId);

            return;
        }

        if ($command === '/cancel') {
            Cache::forget($this->stateKey($chatId));
            $this->bot->sendMessage($chatId, 'Bekor qilindi.', $this->authorizedChat($chatId) ? $this->menu() : $this->removeKeyboard());

            return;
        }

        $state = Cache::get($this->stateKey($chatId));

        if (is_array($state)) {
            $this->continueLogin($chatId, $messageId, $text, $state, $username);

            return;
        }

        $chat = $this->authorizedChat($chatId);

        if (! $chat && ($linkedUser = $this->links->userForChat($chatId))) {
            $this->bot->sendMessage($chatId, '👋 <b>'.TelegramBotService::escape($linkedUser->name)."</b>, bu chatga DarsQil eslatmalari keladi: yangi vazifalar, muddatlar va takrorlash.\nO'chirish: /stop", $this->removeKeyboard());

            return;
        }

        if (! $chat) {
            $this->bot->sendMessage($chatId, "🔒 Bu bot faqat DarsQil administratorlari uchun.\nKirish uchun /login buyrug'ini yuboring.", $this->removeKeyboard());

            return;
        }

        match (true) {
            in_array($command, ['/start', '/menu'], true) => $this->bot->sendMessage($chatId, 'Kerakli bo\'limni tanlang 👇', $this->menu()),
            in_array($text, [self::BUTTON_STATS, '/stats'], true) => $this->bot->sendMessage($chatId, $this->reports->overview(), $this->menu()),
            in_array($text, [self::BUTTON_TRAFFIC, '/traffic'], true) => $this->bot->sendMessage($chatId, $this->reports->traffic(), $this->menu()),
            in_array($text, [self::BUTTON_USERS, '/users'], true) => $this->bot->sendMessage($chatId, $this->reports->latestUsers(), $this->menu()),
            in_array($text, [self::BUTTON_PAYMENTS, '/payments'], true) => $this->bot->sendMessage($chatId, $this->reports->latestPayments(), $this->menu()),
            in_array($text, [self::BUTTON_SUGGESTIONS, '/suggestions'], true) => $this->bot->sendMessage($chatId, $this->reports->latestSuggestions(), $this->menu()),
            in_array($text, [self::BUTTON_NOTIFICATIONS, '/notifications'], true) => $this->toggleNotifications($chat),
            in_array($text, [self::BUTTON_LOGOUT, '/logout'], true) => $this->logout($chat),
            default => $this->bot->sendMessage($chatId, 'Buyruq tushunilmadi. Pastdagi tugmalardan foydalaning 👇', $this->menu()),
        };
    }

    protected function linkAccount(int $chatId, string $token): void
    {
        $user = $this->links->complete($token, $chatId);

        $this->bot->sendMessage($chatId, $user
            ? '✅ <b>'.TelegramBotService::escape($user->name)."</b>, hisobingiz ulandi!\nEndi yangi vazifalar, muddat eslatmalari va takrorlash vaqti shu yerga keladi.\nO'chirish: /stop"
            : "⚠️ Havola eskirgan yoki noto'g'ri. Saytdan \"Telegram'ni ulash\" tugmasini qayta bosing.", $this->removeKeyboard());
    }

    /**
     * Faqat hali ham admin roli bor foydalanuvchiga bog'langan chat qaytadi —
     * admin huquqi olib tashlansa, bot ham avtomatik yopiladi.
     */
    protected function authorizedChat(int $chatId): ?TelegramAdminChat
    {
        $chat = TelegramAdminChat::with('user')->where('chat_id', $chatId)->first();

        if ($chat && ! $chat->user?->hasRole('admin')) {
            $chat->delete();

            return null;
        }

        return $chat;
    }

    protected function startLogin(int $chatId): void
    {
        Cache::put($this->stateKey($chatId), ['step' => 'email'], self::LOGIN_STATE_TTL);

        $this->bot->sendMessage(
            $chatId,
            "👋 <b>DarsQil admin boti</b>\n\nKirish uchun admin hisobingiz <b>email</b>ini yuboring.\nBekor qilish: /cancel",
            $this->removeKeyboard(),
        );
    }

    /**
     * @param  array{step: string, email?: string}  $state
     */
    protected function continueLogin(int $chatId, int $messageId, string $text, array $state, ?string $username): void
    {
        if ($state['step'] === 'email') {
            Cache::put($this->stateKey($chatId), ['step' => 'password', 'email' => Str::lower($text)], self::LOGIN_STATE_TTL);
            $this->bot->sendMessage($chatId, "🔑 Endi <b>parol</b>ni yuboring.\n<i>Xavfsizlik uchun parolli xabar darhol o'chiriladi.</i>");

            return;
        }

        // Parol chat tarixida qolmasligi uchun xabar darhol o'chiriladi.
        $this->bot->deleteMessage($chatId, $messageId);

        $limiterKey = 'telegram-login:'.$chatId;

        if (RateLimiter::tooManyAttempts($limiterKey, self::MAX_LOGIN_ATTEMPTS)) {
            Cache::forget($this->stateKey($chatId));
            $minutes = (int) ceil(RateLimiter::availableIn($limiterKey) / 60);
            $this->bot->sendMessage($chatId, "⛔ Juda ko'p urinish. {$minutes} daqiqadan keyin qayta urinib ko'ring.");

            return;
        }

        $user = User::where('email', $state['email'] ?? '')->first();

        if (! $user || ! Hash::check($text, $user->password) || ! $user->hasRole('admin')) {
            RateLimiter::hit($limiterKey, 900);
            Cache::forget($this->stateKey($chatId));
            $this->bot->sendMessage($chatId, "❌ Login yoki parol noto'g'ri, yoki bu hisob admin emas.\nQayta urinish: /login");

            return;
        }

        RateLimiter::clear($limiterKey);
        Cache::forget($this->stateKey($chatId));

        TelegramAdminChat::updateOrCreate(
            ['chat_id' => $chatId],
            ['user_id' => $user->id, 'telegram_username' => $username, 'notifications_enabled' => true],
        );

        $this->bot->sendMessage(
            $chatId,
            '✅ Xush kelibsiz, <b>'.htmlspecialchars($user->name, ENT_NOQUOTES, 'UTF-8')."</b>!\n\nYangi ro'yxatdan o'tganlar, to'lovlar va taklif/kamchiliklar haqida shu yerga xabar beriladi.",
            $this->menu(),
        );
        $this->bot->sendMessage($chatId, $this->reports->overview(), $this->menu());
    }

    protected function toggleNotifications(TelegramAdminChat $chat): void
    {
        $chat->update(['notifications_enabled' => ! $chat->notifications_enabled]);

        $this->bot->sendMessage(
            $chat->chat_id,
            $chat->notifications_enabled ? '🔔 Xabarnomalar yoqildi.' : "🔕 Xabarnomalar o'chirildi.",
            $this->menu(),
        );
    }

    protected function logout(TelegramAdminChat $chat): void
    {
        $chatId = $chat->chat_id;
        $chat->delete();

        $this->bot->sendMessage($chatId, '👋 Hisobdan chiqdingiz. Qayta kirish: /login', $this->removeKeyboard());
    }

    /**
     * @return array<string, mixed>
     */
    protected function menu(): array
    {
        return [
            'keyboard' => [
                [['text' => self::BUTTON_STATS], ['text' => self::BUTTON_TRAFFIC]],
                [['text' => self::BUTTON_USERS], ['text' => self::BUTTON_PAYMENTS]],
                [['text' => self::BUTTON_SUGGESTIONS], ['text' => self::BUTTON_NOTIFICATIONS]],
                [['text' => self::BUTTON_LOGOUT]],
            ],
            'resize_keyboard' => true,
            'is_persistent' => true,
        ];
    }

    /**
     * @return array<string, bool>
     */
    protected function removeKeyboard(): array
    {
        return ['remove_keyboard' => true];
    }

    protected function stateKey(int $chatId): string
    {
        return 'telegram.login_state.'.$chatId;
    }
}
