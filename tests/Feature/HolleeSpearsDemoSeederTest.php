<?php

use App\Models\Book;
use App\Models\DtmTest;
use App\Models\LanguageExamTest;
use App\Models\Section;
use App\Models\SertifikatTest;
use App\Models\TopicTest;
use App\Models\TopicTestQuestion;
use App\Models\User;
use Database\Seeders\HolleeSpearsDemoSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\ScienceGradeSeeder;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
    Storage::fake('local');
    $this->seed([RolePermissionSeeder::class, ScienceGradeSeeder::class]);
});

test('it seeds varied demo content for Hollee Spears and is safe to re-run', function () {
    $teacher = User::factory()->create(['name' => HolleeSpearsDemoSeeder::TEACHER_NAME]);
    $teacher->assignRole('teacher');

    $this->seed(HolleeSpearsDemoSeeder::class);
    $this->seed(HolleeSpearsDemoSeeder::class);

    expect(Section::where('user_id', $teacher->id)->count())->toBe(7)
        ->and(Section::where('user_id', $teacher->id)->where('price', 0)->count())->toBe(3)
        ->and($teacher->topics()->count())->toBe(17)
        ->and(TopicTest::where('user_id', $teacher->id)->count())->toBe(17)
        ->and(SertifikatTest::where('user_id', $teacher->id)->count())->toBe(4)
        ->and(LanguageExamTest::where('user_id', $teacher->id)->count())->toBe(3)
        ->and(DtmTest::where('user_id', $teacher->id)->first()->questions()->count())->toBe(90)
        ->and(Book::where('user_id', $teacher->id)->count())->toBe(5);

    $imagedQuestion = TopicTestQuestion::whereNotNull('image')->first();
    Storage::disk('public')->assertExists($imagedQuestion->image);

    $bookFile = Book::where('user_id', $teacher->id)->first()->files()->first();
    expect(Storage::disk('local')->get($bookFile->file_path))->toStartWith('%PDF-1.4');

    TopicTestQuestion::with('options')->get()->each(function (TopicTestQuestion $question) {
        expect($question->options->pluck('option_text')->unique())->toHaveCount($question->options->count())
            ->and($question->options->where('is_correct', true))->toHaveCount(1);
    });
});

test('it does nothing when the teacher does not exist', function () {
    $this->seed(HolleeSpearsDemoSeeder::class);

    expect(TopicTest::count())->toBe(0)->and(Book::count())->toBe(0);
});
