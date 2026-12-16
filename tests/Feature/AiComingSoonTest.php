<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function aiTeacher(): User
{
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    return $teacher;
}

test('teacher pages announce the upcoming AI features', function (string $routeName, string $title) {
    $this->actingAs(aiTeacher())->get(route($routeName))
        ->assertOk()
        ->assertSee('Tez orada')
        ->assertSee($title)
        ->assertSee('data-suggestion-open', false);
})->with([
    'test tuzish' => ['tests.index', 'SI bilan test tuzish'],
    "o'yinlar" => ['interesting.index', "SI bilan o'yinlarni tez tuzish"],
    'natijalar tahlili' => ['teacher-students.index', 'SI bilan natijalar tahlili'],
    'tariflar' => ['teacher-plans.index', "SI yordamchi — Premium paketga qo'shiladi"],
]);

test('the AI announcement on the plans page shows no price', function () {
    $html = $this->actingAs(aiTeacher())->get(route('teacher-plans.index'))->assertOk()->getContent();

    $aiBlock = str($html)->after('SI yordamchi')->before('Alohida tariflar')->toString();

    expect($aiBlock)->toContain('Narxlar ishga tushganda e')
        ->not->toContain("so'm");
});

test('the student statistics page announces the AI analysis', function () {
    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($student)->get(route('student-statistics.index'))
        ->assertOk()
        ->assertSee('Tez orada')
        ->assertSee('SI shaxsiy tahlilchi');
});

test('the welcome page announces the upcoming AI with a nav link and a demo section', function () {
    config(['features.ai_enabled' => false]);

    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('href="#sun-iy-intellekt"', false)
        ->assertSee('id="sun-iy-intellekt"', false)
        ->assertSee('Tez orada')
        ->assertSee('id="aiChatDemo"', false)
        ->assertSee(route('register'), false);
});

test('the welcome page announces that AI is live when the feature is enabled', function () {
    config(['features.ai_enabled' => true]);

    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('id="sun-iy-intellekt"', false)
        ->assertSee('Yangi · Ishga tushdi')
        ->assertSee('sun&#039;iy intellekt</span> ishga tushdi', false)
        ->assertSee('SI test rejimida ishlayapti')
        ->assertDontSee('Tez orada · Yangi imkoniyat')
        ->assertDontSee('Namuna · tez orada')
        ->assertDontSee('SI ishga tushganda birinchilardan');
});
