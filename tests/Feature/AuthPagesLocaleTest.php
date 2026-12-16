<?php

use App\Http\Middleware\SetPublicLocale;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

test('login and register pages are uzbek by default', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('<html lang="uz">', false)
        ->assertSee('Hisobingizga kiring')
        ->assertSee('Русский');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Yangi hisob yarating')
        ->assertSee("O'quvchiman");
});

test('auth pages open in russian after visiting the russian site', function () {
    $this->get(route('ru.catalog.index'))->assertOk();

    $this->get(route('login'))
        ->assertOk()
        ->assertSee('<html lang="ru">', false)
        ->assertSee('Войдите в аккаунт')
        ->assertSee('Пароль')
        ->assertDontSee('Hisobingizga kiring');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Создайте аккаунт')
        ->assertSee('Я ученик')
        ->assertSee('Регистрируясь, вы соглашаетесь');

    $this->get(route('password.request'))->assertOk()->assertSee('Восстановление пароля');
});

test('the language can be switched on the auth pages', function () {
    $this->get(route('register', ['lang' => 'ru']))->assertOk()->assertSee('Создайте аккаунт');
    expect(session(SetPublicLocale::SESSION_KEY))->toBe('ru');

    $this->get(route('register', ['lang' => 'uz']))->assertOk()->assertSee('Yangi hisob yarating');
});

test('register validation errors are shown in the chosen language', function () {
    $this->withSession([SetPublicLocale::SESSION_KEY => 'ru'])
        ->from(route('register'))
        ->post(route('register'), ['name' => '', 'email' => 'not-an-email', 'role' => 'student'])
        ->assertSessionHasErrors([
            'name' => 'Поле «Имя» обязательно для заполнения.',
            'email' => 'Поле «Email» должно быть корректным email-адресом.',
        ]);
});

test('failed login message is russian for russian visitors', function () {
    $this->withSession([SetPublicLocale::SESSION_KEY => 'ru'])
        ->post(route('login'), ['email' => 'nobody@example.com', 'password' => 'wrong-password'])
        ->assertSessionHasErrors(['email' => 'Неверный email или пароль.']);
});
