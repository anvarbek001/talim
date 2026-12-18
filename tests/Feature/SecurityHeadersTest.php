<?php

use Illuminate\Support\Facades\Route;

test('public pages carry the security headers', function () {
    $response = $this->get(route('pricing'))->assertOk()
        ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
        ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

    expect($response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'")
        ->toContain("frame-ancestors 'self'")
        ->toContain("object-src 'none'")
        ->toContain('https://www.youtube-nocookie.com')
        ->toContain('wss://*.livekit.cloud')
        ->not->toContain('googletagmanager')
        ->not->toContain('mc.yandex');
});

test('hsts is only sent when the site runs over https', function () {
    config(['app.url' => 'http://localhost']);
    $this->get(route('pricing'))->assertHeaderMissing('Strict-Transport-Security');

    config(['app.url' => 'https://darsqil.uz']);
    $this->get(route('pricing'))->assertHeader('Strict-Transport-Security', 'max-age=31536000');
});

test('the outdated x-xss-protection header is dropped', function () {
    Route::get('/_test/xss-header', fn () => response('ok')->header('X-XSS-Protection', '1; mode=block'));

    $this->get('/_test/xss-header')->assertOk()->assertHeaderMissing('X-XSS-Protection');
});

test('non html responses only restrict framing', function () {
    $this->get(route('sitemap'))->assertOk()
        ->assertHeader('Content-Security-Policy', "frame-ancestors 'self'");
});

test('analytics scripts and their csp sources appear only when configured', function () {
    $this->get(route('pricing'))->assertDontSee('googletagmanager.com', false)->assertDontSee('mc.yandex.ru', false);

    config(['services.analytics.google_id' => 'G-TEST123', 'services.analytics.yandex_id' => '12345678']);

    $response = $this->get(route('pricing'))
        ->assertSee('gtag/js?id=G-TEST123', false)
        ->assertSee('ym(12345678', false);

    expect($response->headers->get('Content-Security-Policy'))
        ->toContain('https://www.googletagmanager.com')
        ->toContain('https://mc.yandex.ru');
});

test('a malformed analytics id is never printed into the page', function () {
    config(['services.analytics.google_id' => 'G-1"><script>alert(1)</script>', 'services.analytics.yandex_id' => '1);alert(1']);

    $this->get(route('pricing'))->assertOk()->assertDontSee('alert(1', false);
});
