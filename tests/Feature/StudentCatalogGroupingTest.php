<?php

use App\Models\Book;
use App\Models\Grade;
use App\Models\Purchase;
use App\Models\Science;
use App\Models\Section;
use App\Models\Topic;
use App\Models\TopicTest;
use App\Models\User;
use App\Services\TopicTestService;

function makeCatalogTopicTest(User $teacher, string $title): TopicTest
{
    $science = new Science(['title' => 'Fan '.$title, 'icon' => 'bi-calculator']);
    $science->color = '#000000';
    $science->save();

    $grade = Grade::create(['title' => 'Sinf '.$title]);
    $section = Section::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'title' => 'Bo\'lim '.$title,
        'description' => 'Tavsif',
    ]);
    $topic = Topic::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'section_id' => $section->id,
        'title' => 'Mavzu '.$title,
        'description' => 'Tavsif',
    ]);

    return app(TopicTestService::class)->create([
        'science_id' => $science->id,
        'grade_id' => $grade->id,
        'section_id' => $section->id,
        'topic_id' => $topic->id,
        'title' => $title,
        'duration_minutes' => 20,
        'questions' => [
            ['text' => '2 + 2 nechchiga teng?', 'options' => [['text' => '3'], ['text' => '4']], 'correct' => 1],
        ],
    ], $teacher->id);
}

function makeCatalogBook(User $teacher, string $title, int $price = 0): Book
{
    $book = Book::create(['user_id' => $teacher->id, 'title' => $title, 'price' => $price]);
    $book->files()->create(['file_path' => "books/{$book->id}/kitob.pdf", 'original_name' => 'kitob.pdf']);

    return $book;
}

function subscribeStudentTo(User $student, User $teacher): Purchase
{
    return Purchase::create([
        'user_id' => $student->id,
        'purchasable_type' => User::class,
        'purchasable_id' => $teacher->id,
        'price' => 20000,
        'expires_at' => now()->addMonth(),
    ]);
}

test('tests are grouped by science and every card names its teacher', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Karimov Ustoz']);
    $student = User::factory()->student()->create();
    $test = makeCatalogTopicTest($teacher, 'Kasrlar nazorati');

    $this->actingAs($student)
        ->get(route('student-tests.index'))
        ->assertOk()
        ->assertSeeInOrder([$test->science->title, 'Karimov Ustoz', 'Kasrlar nazorati']);
});

test('tests can be grouped by teacher with the subscription status in the header', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Obunali Ustoz', 'subscription_price' => 20000]);
    $otherTeacher = User::factory()->teacher()->create(['name' => 'Boshqa Ustoz', 'subscription_price' => 15000]);
    $student = User::factory()->student()->create();
    makeCatalogTopicTest($teacher, 'Birinchi test');
    makeCatalogTopicTest($otherTeacher, 'Ikkinchi test');
    subscribeStudentTo($student, $teacher);

    $this->actingAs($student)
        ->get(route('student-tests.index', ['group' => 'teacher']))
        ->assertOk()
        ->assertSeeInOrder(['Boshqa Ustoz', "Obuna bo'lish", 'Ikkinchi test', 'Obunali Ustoz', 'Obunangiz faol', 'Birinchi test'], false);
});

test('a paid topic test is shown as opened by the teacher subscription', function () {
    $teacher = User::factory()->teacher()->create(['name' => 'Obunali Ustoz']);
    $student = User::factory()->student()->create();
    $test = makeCatalogTopicTest($teacher, 'Pullik test');
    $test->section->update(['price' => 30000]);

    $this->actingAs($student)
        ->get(route('student-tests.index'))
        ->assertSee(route('student-purchases.store', ['section', $test->section_id]), false)
        ->assertDontSee('obunasi orqali ochiq');

    subscribeStudentTo($student, $teacher);

    $this->actingAs($student)
        ->get(route('student-tests.index'))
        ->assertSee('Obunali Ustoz obunasi orqali ochiq')
        ->assertSee(route('student-tests.start', ['topic', $test->id]), false)
        ->assertDontSee(route('student-purchases.store', ['section', $test->section_id]), false);
});

test('tests can be searched by teacher name and filtered by teacher', function () {
    $teacherA = User::factory()->teacher()->create(['name' => 'Aliyev Sardor']);
    $teacherB = User::factory()->teacher()->create(['name' => 'Rahimova Nilufar']);
    $student = User::factory()->student()->create();
    $sardorTest = makeCatalogTopicTest($teacherA, 'Sardor testi');
    $nilufarTest = makeCatalogTopicTest($teacherB, 'Nilufar testi');
    $startUrl = fn (TopicTest $test) => route('student-tests.start', ['topic', $test->id]);

    $this->actingAs($student)
        ->get(route('student-tests.index', ['q' => 'rahimova']))
        ->assertSee($startUrl($nilufarTest), false)
        ->assertDontSee($startUrl($sardorTest), false);

    $this->actingAs($student)
        ->get(route('student-tests.index', ['teacher' => $teacherA->id]))
        ->assertSee($startUrl($sardorTest), false)
        ->assertDontSee($startUrl($nilufarTest), false);
});

test('books are grouped by teacher and show access through the subscription', function () {
    $teacherA = User::factory()->teacher()->create(['name' => 'Aliyev Sardor']);
    $teacherB = User::factory()->teacher()->create(['name' => 'Rahimova Nilufar']);
    $student = User::factory()->student()->create();
    makeCatalogBook($teacherB, 'Nilufar kitobi', 25000);
    makeCatalogBook($teacherA, 'Sardor kitobi');
    subscribeStudentTo($student, $teacherB);

    $this->actingAs($student)
        ->get(route('student-books.index'))
        ->assertOk()
        ->assertSeeInOrder(['Aliyev Sardor', 'Sardor kitobi', 'Rahimova Nilufar', 'Obunangiz faol', 'Nilufar kitobi', 'Rahimova Nilufar obunasi orqali ochiq']);
});

test('books can be searched by teacher name and filtered by teacher', function () {
    $teacherA = User::factory()->teacher()->create(['name' => 'Aliyev Sardor']);
    $teacherB = User::factory()->teacher()->create(['name' => 'Rahimova Nilufar']);
    $student = User::factory()->student()->create();
    makeCatalogBook($teacherA, 'Sardor kitobi');
    makeCatalogBook($teacherB, 'Nilufar kitobi');

    $this->actingAs($student)
        ->get(route('student-books.index', ['q' => 'Rahimova']))
        ->assertSee('Nilufar kitobi')
        ->assertDontSee('Sardor kitobi');

    $this->actingAs($student)
        ->get(route('student-books.index', ['teacher' => $teacherA->id]))
        ->assertSee('Sardor kitobi')
        ->assertDontSee('Nilufar kitobi');
});
