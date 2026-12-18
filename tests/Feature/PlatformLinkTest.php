<?php

use App\Http\Controllers\PlatformLinkController;
use App\Models\PlatformClick;
use App\Models\User;
use App\Models\Visit;
use App\Services\TelegramReportService;
use App\Services\TrafficReportService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

/**
 * @return array{platform: string, name: string, people: int, clicks: int, registered: int, people_total: int}
 */
function platformRow(string $platform, int $days = 7): array
{
    return collect(app(TrafficReportService::class)->platforms($days))->firstWhere('platform', $platform);
}

test('each platform link is counted and opens the home page', function (string $platform, string $source) {
    $this->get("/{$platform}")
        ->assertRedirect(route('welcome', ['utm_source' => $platform]))
        ->assertCookie(PlatformLinkController::VISITOR_COOKIE);
    $this->get(route('welcome', ['utm_source' => $platform]))->assertOk();

    expect(PlatformClick::sole()->platform)->toBe($platform)
        ->and(Visit::sole()->source)->toBe($source);
})->with([
    ['instagram', 'Instagram'], ['telegram', 'Telegram'], ['youtube', 'YouTube'], ['boshqa', 'Boshqa platformalar'],
]);

test('the same person is counted once however many times they come', function () {
    $visitor = fake()->uuid();

    $this->withCookie(PlatformLinkController::VISITOR_COOKIE, $visitor)->get('/instagram');
    $this->withCookie(PlatformLinkController::VISITOR_COOKIE, $visitor)->get('/instagram');
    $this->withCookie(PlatformLinkController::VISITOR_COOKIE, 'buzilgan')->get('/instagram');

    expect(platformRow('instagram'))->toMatchArray(['people' => 2, 'clicks' => 3])
        ->and(platformRow('youtube'))->toMatchArray(['people' => 0, 'clicks' => 0, 'people_total' => 0]);
});

test('signed in users are counted but link preview bots are not', function () {
    $this->get('/telegram', ['User-Agent' => 'TelegramBot (like TwitterBot)'])->assertRedirect();
    expect(PlatformClick::count())->toBe(0);

    $this->actingAs(User::factory()->create())->get('/telegram')->assertRedirect();
    expect(PlatformClick::count())->toBe(1);
});

test('a sign up is credited to the platform the person came from', function () {
    $this->get('/youtube');
    $this->post(route('register'), [
        'name' => 'Yangi Oquvchi', 'email' => 'yangi@example.com', 'role' => 'student',
        'password' => 'Parol-12345', 'password_confirmation' => 'Parol-12345',
    ])->assertRedirect();

    expect(platformRow('youtube')['registered'])->toBe(1);
});

test('admins see the links and figures on the dashboard, traffic page and telegram report', function () {
    PlatformClick::factory()->count(3)->create();
    PlatformClick::factory()->create(['created_at' => now()->subDays(100)]);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    expect(platformRow('instagram'))->toMatchArray(['people' => 3, 'people_total' => 4]);

    foreach (['admin.dashboard', 'admin.traffic'] as $page) {
        $this->actingAs($admin)->get(route($page))->assertOk()
            ->assertSee('Qaysi platformadan nechta odam kirdi')
            ->assertSee(route('platform-link', 'instagram'))
            ->assertSee(route('platform-link', 'boshqa'));
    }

    expect(app(TelegramReportService::class)->traffic())->toContain('Instagram — 3 odam');
});
