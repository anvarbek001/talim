<?php

use App\Jobs\NotifyTelegramAdmins;
use App\Models\ClickTransaction;
use App\Models\Suggestion;
use App\Models\TelegramAdminChat;
use App\Models\User;
use App\Services\TelegramUpdateHandler;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);

    config([
        'services.telegram.bot_token' => 'test-token',
        'services.telegram.webhook_secret' => 'webhook-secret',
    ]);

    Http::fake(['api.telegram.org/*' => Http::response(['ok' => true, 'result' => []])]);
});

function telegramMessage(int $chatId, string $text, int $messageId = 1): array
{
    return [
        'update_id' => $messageId,
        'message' => [
            'message_id' => $messageId,
            'from' => ['id' => $chatId, 'username' => 'boss'],
            'chat' => ['id' => $chatId, 'type' => 'private'],
            'text' => $text,
        ],
    ];
}

function sendToBot(int $chatId, string $text, int $messageId = 1): void
{
    app(TelegramUpdateHandler::class)->handle(telegramMessage($chatId, $text, $messageId));
}

function makeTelegramAdmin(): User
{
    $admin = User::factory()->create(['email' => 'admin@example.com', 'password' => 'secret-pass']);
    $admin->assignRole('admin');

    return $admin;
}

function telegramSentTexts(): array
{
    return collect(Http::recorded())
        ->map(fn (array $pair) => $pair[0])
        ->filter(fn (Request $request) => str_ends_with($request->url(), '/sendMessage'))
        ->map(fn (Request $request) => $request['text'])
        ->values()
        ->all();
}

test('an admin can log in to the bot with email and password and the password message is deleted', function () {
    $admin = makeTelegramAdmin();

    sendToBot(555, '/start', 1);
    sendToBot(555, 'admin@example.com', 2);
    sendToBot(555, 'secret-pass', 3);

    expect(TelegramAdminChat::where('chat_id', 555)->value('user_id'))->toBe($admin->id);

    Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/deleteMessage')
        && $request['chat_id'] === 555
        && $request['message_id'] === 3);

    expect(collect(telegramSentTexts())->contains(fn ($text) => str_contains($text, 'DarsQil statistikasi')))->toBeTrue();
});

test('a wrong password does not authorize the chat', function () {
    makeTelegramAdmin();

    sendToBot(555, '/login', 1);
    sendToBot(555, 'admin@example.com', 2);
    sendToBot(555, 'wrong-pass', 3);

    expect(TelegramAdminChat::where('chat_id', 555)->exists())->toBeFalse();
});

test('a non-admin account cannot log in to the bot', function () {
    $teacher = User::factory()->create(['email' => 'teacher@example.com', 'password' => 'secret-pass']);
    $teacher->assignRole('teacher');

    sendToBot(555, '/login', 1);
    sendToBot(555, 'teacher@example.com', 2);
    sendToBot(555, 'secret-pass', 3);

    expect(TelegramAdminChat::where('chat_id', 555)->exists())->toBeFalse();
});

test('an unauthorized chat cannot see statistics', function () {
    User::factory()->create(['name' => 'Yashirin Foydalanuvchi']);

    sendToBot(777, '👥 Foydalanuvchilar');

    $texts = telegramSentTexts();
    expect($texts)->toHaveCount(1)
        ->and($texts[0])->toContain('faqat DarsQil administratorlari')
        ->and($texts[0])->not->toContain('Yashirin Foydalanuvchi');
});

test('a logged in admin can list users and payments', function () {
    $admin = makeTelegramAdmin();
    TelegramAdminChat::create(['chat_id' => 555, 'user_id' => $admin->id]);

    $student = User::factory()->create(['name' => 'Ali Valiyev']);
    $student->assignRole('student');
    ClickTransaction::create([
        'user_id' => $student->id,
        'type' => 'topup',
        'amount' => 50000,
        'status' => 'paid',
    ]);

    sendToBot(555, '👥 Foydalanuvchilar', 1);
    sendToBot(555, "💳 To'lovlar", 2);

    $texts = telegramSentTexts();
    expect($texts[0])->toContain('Ali Valiyev')->toContain("O'quvchi")
        ->and($texts[1])->toContain("50 000 so'm")->toContain("Hisobni to'ldirish");
});

test('the bot access is revoked when the user loses the admin role', function () {
    $admin = makeTelegramAdmin();
    TelegramAdminChat::create(['chat_id' => 555, 'user_id' => $admin->id]);
    $admin->removeRole('admin');

    sendToBot(555, '📊 Statistika');

    expect(TelegramAdminChat::where('chat_id', 555)->exists())->toBeFalse();
});

test('admins are notified on telegram when a new user registers', function () {
    $admin = makeTelegramAdmin();
    TelegramAdminChat::create(['chat_id' => 555, 'user_id' => $admin->id]);

    $this->post(route('register'), [
        'name' => 'Yangi Talaba',
        'email' => 'yangi@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'role' => 'student',
    ])->assertRedirect();

    Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/sendMessage')
        && $request['chat_id'] === 555
        && str_contains($request['text'], 'Yangi Talaba')
        && str_contains($request['text'], "O'quvchi"));
});

test('a telegram notification is queued when a click payment becomes paid', function () {
    Bus::fake();

    $transaction = ClickTransaction::create([
        'user_id' => User::factory()->create()->id,
        'type' => 'topup',
        'amount' => 10000,
        'status' => 'pending',
    ]);

    $transaction->update(['status' => 'prepared']);
    Bus::assertNotDispatchedAfterResponse(NotifyTelegramAdmins::class);

    $transaction->update(['status' => 'paid']);
    Bus::assertDispatchedAfterResponse(NotifyTelegramAdmins::class, fn (NotifyTelegramAdmins $job) => $job->kind === NotifyTelegramAdmins::NEW_PAYMENT
        && $job->subjectId === $transaction->id);
});

test('the webhook rejects requests without the secret token', function () {
    $this->postJson(route('telegram.webhook'), telegramMessage(555, '/start'))->assertForbidden();

    $this->postJson(route('telegram.webhook'), telegramMessage(555, '/start'), ['X-Telegram-Bot-Api-Secret-Token' => 'webhook-secret'])
        ->assertOk();
});

test('admins receive a telegram message when a user sends a suggestion', function () {
    $admin = makeTelegramAdmin();
    TelegramAdminChat::create(['chat_id' => 555, 'user_id' => $admin->id]);

    $teacher = User::factory()->create(['name' => 'Aziz Karimov']);
    $teacher->assignRole('teacher');

    $this->actingAs($teacher)->postJson(route('suggestions.store'), [
        'type' => 'suggestion',
        'message' => "Guruhlarga uy vazifasi berish imkoni qo'shilsa yaxshi bo'lardi.",
    ])->assertCreated();

    Http::assertSent(fn (Request $request) => str_ends_with($request->url(), '/sendMessage')
        && $request['chat_id'] === 555
        && str_contains($request['text'], 'Aziz Karimov')
        && str_contains($request['text'], "O'qituvchi")
        && str_contains($request['text'], 'uy vazifasi'));
});

test('a logged in admin can list the latest suggestions in the bot', function () {
    $admin = makeTelegramAdmin();
    TelegramAdminChat::create(['chat_id' => 555, 'user_id' => $admin->id]);
    Suggestion::factory()->bug()->create(['message' => 'Video dars ovozsiz chiqyapti']);

    sendToBot(555, '💡 Takliflar');

    expect(telegramSentTexts()[0])->toContain('Video dars ovozsiz chiqyapti')->toContain('Kamchilik');
});
