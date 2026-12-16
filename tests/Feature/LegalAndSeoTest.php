<?php

use App\Models\User;
use Illuminate\Support\Facades\Notification;
use Symfony\Component\Mailer\Exception\TransportException;

test('sitemap is valid xml listing only public pages', function () {
    $response = $this->get('/sitemap.xml');

    $response->assertOk();
    expect($response->headers->get('Content-Type'))->toContain('application/xml');

    $xml = simplexml_load_string($response->getContent());
    expect($xml)->not->toBeFalse();

    $locations = [];
    foreach ($xml->url as $url) {
        $locations[] = (string) $url->loc;
    }
    expect($locations)->toContain(route('welcome'), route('register'), route('legal.offer'), route('legal.privacy'), route('legal.terms'))
        ->and(collect($locations)->filter(fn ($loc) => str_contains($loc, 'dashboard') || str_contains($loc, 'admin')))->toBeEmpty();
});

test('the sitemap starts with the xml declaration but the blade template never contains a php short open tag', function () {
    expect(file_get_contents(resource_path('views/sitemap.blade.php')))->not->toContain('<?');
    expect($this->get('/sitemap.xml')->getContent())->toStartWith('<?xml version="1.0" encoding="UTF-8"?>');
});

test('legal pages are public and show company requisites or a visible placeholder', function (string $route, string $title) {
    config(['legal.company_name' => 'DarsQil MChJ', 'legal.address' => null]);

    $this->get(route($route))
        ->assertOk()
        ->assertSee($title)
        ->assertSee('DarsQil MChJ')
        ->assertSee("[to'ldirilmagan]", false)
        ->assertDontSee('STIR')
        ->assertDontSee('Bank rekvizitlari');
})->with([
    ['legal.offer', 'Ommaviy oferta'],
    ['legal.privacy', 'Maxfiylik siyosati'],
    ['legal.terms', 'Foydalanish shartlari'],
]);

test('the welcome footer and register form link to the legal pages', function () {
    $this->get(route('welcome'))
        ->assertSee(route('legal.offer'), false)
        ->assertSee(route('legal.privacy'), false)
        ->assertSee(route('legal.terms'), false);

    $this->get(route('register'))
        ->assertSee(route('legal.privacy'), false)
        ->assertSee(route('legal.terms'), false);
});

test('the register form is fully in uzbek', function () {
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Ism-familiya')
        ->assertSee('Parolni tasdiqlang')
        ->assertSee('>Rol<', false)
        ->assertDontSee('Confirm Password')
        ->assertDontSee("Ro'l", false);
});

test('validation messages are in uzbek', function () {
    $this->post(route('register'), [])
        ->assertSessionHasErrors(['email' => "Email to'ldirilishi shart."]);
});

test('the login page links to password reset when it is enabled', function () {
    config(['features.password_reset_enabled' => true]);
    $this->get(route('login'))->assertSee(route('password.request'), false)->assertSee('Parolni unutdingizmi?');

    config(['features.password_reset_enabled' => false]);
    $this->get(route('login'))->assertDontSee(route('password.request'), false);
    $this->get(route('password.request'))->assertRedirect(route('login'));
});

test('a mail server failure during password reset shows a friendly error instead of a crash', function () {
    config(['features.password_reset_enabled' => true]);
    $user = User::factory()->create();
    Notification::shouldReceive('send')->andThrow(new TransportException('530 Relaying not allowed'));

    $this->from(route('password.request'))
        ->post(route('password.email'), ['email' => $user->email])
        ->assertRedirect(route('password.request'))
        ->assertSessionHasErrors('email');
});
