<?php

use App\Models\User;
use App\Models\Visit;
use App\Services\TelegramReportService;
use App\Services\TrafficReportService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

/**
 * @param  array<string, mixed>  $attributes
 */
function trafficVisit(array $attributes = []): Visit
{
    return Visit::create($attributes + [
        'source' => 'Google', 'landing_path' => '/fanlar', 'exit_path' => '/narxlar', 'page_views' => 2,
    ]);
}

test('a guest session is one visit with its source, landing and last page', function () {
    $this->get(route('catalog.index'), ['referer' => 'https://www.google.com/search?q=dtm'])->assertOk();
    $this->get(route('pricing'))->assertOk();

    $visit = Visit::sole();
    expect($visit->source)->toBe('Google')
        ->and($visit->referrer_host)->toBe('google.com')
        ->and($visit->landing_path)->toBe('/fanlar')
        ->and($visit->exit_path)->toBe('/narxlar')
        ->and($visit->page_views)->toBe(2)
        ->and($visit->reached_register_at)->toBeNull();

    $this->get(route('register'))->assertOk();
    expect($visit->refresh()->reached_register_at)->not->toBeNull();
});

test('utm source wins over the referrer and our own pages are not a referrer', function () {
    $this->get(route('pricing', ['utm_source' => 'telegram_kanal', 'utm_campaign' => 'dekabr']), ['referer' => 'https://google.com/']);
    expect(Visit::sole())->source->toBe('Telegram')->utm_campaign->toBe('dekabr');

    $this->flushSession();
    $this->get(route('pricing'), ['referer' => url('/fanlar')]);
    expect(Visit::latest('id')->first()->source)->toBe(Visit::SOURCE_DIRECT);
});

test('bots and signed in users are not counted', function () {
    $this->get(route('pricing'), ['User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1)'])->assertOk();
    $this->actingAs(User::factory()->create())->get(route('pricing'))->assertOk();

    expect(Visit::count())->toBe(0);
});

test('registration is linked to the visit and the sign up goal is sent once', function () {
    config(['services.analytics.google_id' => 'G-TEST123']);

    $this->get(route('register'))->assertOk();
    $this->post(route('register'), [
        'name' => 'Yangi Oquvchi', 'email' => 'yangi@example.com', 'role' => 'student',
        'password' => 'Parol-12345', 'password_confirmation' => 'Parol-12345',
    ])->assertRedirect();

    expect(Visit::sole()->registered_at)->not->toBeNull();

    auth()->user()->markEmailAsVerified();
    $this->get(route('student_dashboard'))->assertOk()->assertSee("gtag('event', 'sign_up')", false);
    $this->get(route('student_dashboard'))->assertOk()->assertDontSee('googletagmanager', false);
});

test('signing in to an existing account is not reported as leaving', function () {
    $user = User::factory()->create(['password' => bcrypt('Parol-12345')]);
    $user->assignRole('student');

    $this->get(route('login'))->assertOk();
    $this->post(route('login'), ['email' => $user->email, 'password' => 'Parol-12345'])->assertRedirect();

    $summary = app(TrafficReportService::class)->summary();
    expect($summary['logged_in'])->toBe(1)->and($summary['left'])->toBe(0)->and($summary['exits'])->toBe([]);
});

test('the report shows sources, conversion and where guests leave', function () {
    trafficVisit(['registered_at' => now(), 'reached_register_at' => now(), 'exit_path' => '/register']);
    trafficVisit();
    trafficVisit();
    trafficVisit(['source' => 'Telegram', 'landing_path' => '/', 'exit_path' => '/', 'page_views' => 1]);
    trafficVisit()->forceFill(['created_at' => now()->subDays(40)])->save();

    $summary = app(TrafficReportService::class)->summary(7);

    expect($summary['visits'])->toBe(4)
        ->and($summary['engaged'])->toBe(3)
        ->and($summary['registered'])->toBe(1)
        ->and($summary['left'])->toBe(3)
        ->and($summary['conversion'])->toBe(25.0)
        ->and($summary['sources'][0])->toBe(['name' => 'Google', 'visits' => 3, 'registered' => 1, 'conversion' => 33.3])
        ->and($summary['exits'][0])->toBe(['name' => '/narxlar', 'visits' => 2, 'share' => 66.7]);
});

test('admins see the traffic page and others do not', function () {
    trafficVisit();
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->get(route('admin.traffic', ['days' => 30]))->assertOk()
        ->assertSee('<title> Trafik — DarsQil Admin </title>', false)
        ->assertSee('Google')->assertSee('/narxlar')->assertSee('ulanmagan');

    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');
    expect($this->actingAs($teacher)->get(route('admin.traffic'))->status())->not->toBe(200);
});

test('the telegram traffic report is safe html', function () {
    trafficVisit(['source' => '<b>evil', 'exit_path' => '/dtm-sinov']);

    $text = app(TelegramReportService::class)->traffic();

    expect($text)->toContain('📈')->toContain('/dtm-sinov')->toContain('&lt;b&gt;evil')->not->toContain('<b>evil');
});

test('old visits are pruned', function () {
    trafficVisit();
    trafficVisit()->forceFill(['created_at' => now()->subDays(Visit::KEEP_DAYS + 1)])->save();

    $this->artisan('model:prune', ['--model' => [Visit::class]])->assertSuccessful();

    expect(Visit::count())->toBe(1);
});
