<?php

use App\Http\Controllers\AdminController;
use App\Models\Book;
use App\Models\Science;
use App\Models\SertifikatTest;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $this->admin = User::factory()->create();
    $this->admin->assignRole('admin');
});

function panelTeacher(string $name): User
{
    $teacher = User::factory()->create(['name' => $name]);
    $teacher->assignRole('teacher');

    return $teacher;
}

test('the teacher ranking on the dashboard is paginated', function () {
    foreach (range(1, AdminController::PER_PAGE + 1) as $number) {
        $book = Book::create(['user_id' => panelTeacher(sprintf('Reyting ustozi %02d', $number))->id, 'title' => 'Kitob', 'price' => 1000]);
        $book->purchases()->create(['user_id' => $this->admin->id, 'price' => 100000 - $number * 1000]);
    }

    $this->actingAs($this->admin)->get(route('admin.dashboard'))->assertOk()
        ->assertSee('Reyting ustozi 10')->assertDontSee('Reyting ustozi 11')
        ->assertSee('1–10 / jami 11 ta')->assertSee('reyting=2#reyting', false);

    $this->actingAs($this->admin)->get(route('admin.dashboard', ['reyting' => 2]))
        ->assertSee('Reyting ustozi 11')->assertDontSee('Reyting ustozi 10');
});

test('traffic tables have separate pages and keep the chosen period', function () {
    foreach (range(1, 12) as $number) {
        Visit::create([
            'token' => fake()->uuid(), 'source' => sprintf('Manba-%02d', $number),
            'landing_path' => sprintf('/kirish-%02d', $number), 'exit_path' => '/narxlar', 'page_views' => 1, 'is_mobile' => false,
        ]);
    }

    $this->actingAs($this->admin)->get(route('admin.traffic', ['days' => 30, 'manba' => 2]))->assertOk()
        ->assertSee('11–12 / jami 12 ta')->assertSee('1–10 / jami 12 ta')
        ->assertSee('days=30&amp;manba=2&amp;kirish=2#kirish', false);
});

test('payouts are split into tabs and every tab is paginated', function () {
    $teacher = panelTeacher('Hisobli Ustoz');
    $teacher->forceFill(['balance' => 500000])->save();
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'amount' => 500000, 'price' => 500000]);
    foreach (range(1, 12) as $number) {
        TeacherPayout::create(['teacher_id' => $teacher->id, 'admin_id' => $this->admin->id, 'amount' => 1000, 'note' => "Izoh-{$number}-son"]);
    }

    $this->actingAs($this->admin)->get(route('admin.payouts.index'))->assertOk()
        ->assertSee('data-action="'.route('admin.payouts.store', $teacher).'"', false)
        ->assertDontSee('Berilgan pullar tarixi');

    $this->actingAs($this->admin)->get(route('admin.payouts.index', ['tab' => 'payouts']))
        ->assertSee('Berilgan pullar tarixi')->assertSee('1–10 / jami 12 ta')->assertSee('tab=payouts&amp;payouts=2', false);

    $this->actingAs($this->admin)->get(route('admin.payouts.index', ['teacher' => $teacher->id]))
        ->assertSee('Sotuvlardan tushgan daromadlar — Hisobli Ustoz');
    $this->actingAs($this->admin)->get(route('admin.payouts.index', ['tab' => ['massiv']]))->assertOk();
});

test('the tests page shows one type at a time and returns to it after a deletion', function () {
    $teacher = panelTeacher('Testchi Ustoz');
    $science = Science::firstOrCreate(['title' => 'Ingliz tili'], ['icon' => 'bi-book', 'color' => '#000']);
    $test = SertifikatTest::create(['user_id' => $teacher->id, 'science_id' => $science->id, 'title' => 'CEFR sinovi', 'duration_minutes' => 90, 'price' => 0]);
    $tab = route('admin.tests.index', ['type' => 'sertifikat']);

    $this->actingAs($this->admin)->get(route('admin.tests.index'))->assertOk()->assertSee('CEFR sinovi');
    $this->actingAs($this->admin)->get(route('admin.tests.index', ['type' => 'dtm']))->assertOk()->assertDontSee('CEFR sinovi');

    $this->actingAs($this->admin)->from($tab)->delete(route('admin.tests.sertifikat.destroy', $test))->assertRedirect($tab);
});
