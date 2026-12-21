<?php

use App\Models\Book;
use App\Models\Grade;
use App\Models\Lesson;
use App\Models\LessonFile;
use App\Models\PayoutRequest;
use App\Models\Science;
use App\Models\Section;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\Topic;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Hash;

beforeEach(function () {
    config(['features.lessons_enabled' => true]);
    $this->seed(RolePermissionSeeder::class);
});

function fixUser(string $role, array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->assignRole($role);

    return $user;
}

function fixSection(User $teacher, string $title, string $gradeTitle = '7-sinf', int $price = 0): Section
{
    $science = Science::firstWhere('title', 'Fizika') ?? tap(new Science(['title' => 'Fizika', 'icon' => 'bi-lightning']), function (Science $science): void {
        $science->color = '#000000';
        $science->save();
    });

    return Section::create([
        'user_id' => $teacher->id,
        'science_id' => $science->id,
        'grade_id' => Grade::firstOrCreate(['title' => $gradeTitle])->id,
        'title' => $title,
        'price' => $price,
    ]);
}

function fixLesson(Section $section, string $title): Lesson
{
    $topic = Topic::create([
        'user_id' => $section->user_id,
        'science_id' => $section->science_id,
        'grade_id' => $section->grade_id,
        'section_id' => $section->id,
        'title' => $title.' mavzusi',
    ]);

    return Lesson::create([
        'user_id' => $section->user_id,
        'science_id' => $section->science_id,
        'grade_id' => $section->grade_id,
        'section_id' => $section->id,
        'topic_id' => $topic->id,
        'title' => $title,
        'description' => 'Tavsif',
    ]);
}

test('1, 14: teacher dashboard lists sales from the earnings ledger and labels the weekly chart', function () {
    $teacher = fixUser('teacher');
    $buyer = fixUser('student', ['name' => 'Xaridor Ali']);
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Optika kitobi', 'price' => 120000]);
    TeacherEarning::factory()->create([
        'teacher_id' => $teacher->id,
        'buyer_id' => $buyer->id,
        'purchasable_type' => Book::class,
        'purchasable_id' => $book->id,
        'price' => 120000,
        'amount' => 116400,
    ]);

    $this->actingAs($teacher)->get(route('dashboard'))
        ->assertOk()
        ->assertSee("So'nggi sotuvlar")
        ->assertSee('Xaridor Ali')
        ->assertSee('Optika kitobi')
        ->assertSee('Xaridorlarim')
        ->assertDontSee("Hali sotuv bo'lmagan.")
        ->assertSee('week-val', false)
        ->assertSee(now()->format('d.m'));
});

test('3: logout lives in the account menu with a door icon', function () {
    $teacher = fixUser('teacher');

    $this->actingAs($teacher)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('account-menu', false)
        ->assertSee('Hisob menyusi')
        ->assertSee('bi-door-open', false)
        ->assertDontSee('bi-box-arrow-right', false);
});

test('4: the youtube guide is served inside the site', function () {
    $teacher = fixUser('teacher');

    $this->actingAs($teacher)->get(route('guides.youtube'))
        ->assertOk()
        ->assertSee("Ko'rinishni \"Unlisted\" qiling");

    $this->actingAs($teacher)->get(route('lesson'))
        ->assertOk()
        ->assertSee(route('guides.youtube'))
        ->assertDontSee('claude.ai');
});

test('5: my lessons shows every section when no section is chosen', function () {
    $teacher = fixUser('teacher');
    fixLesson(fixSection($teacher, 'Birinchi bolim'), 'Birinchi dars');
    fixLesson(fixSection($teacher, 'Ikkinchi bolim'), 'Ikkinchi dars');

    $this->actingAs($teacher)->get(route('lessons.mine'))
        ->assertOk()
        ->assertSee('Birinchi dars')
        ->assertSee('Ikkinchi dars');
});

test('6: general grades are called Umumiy and have no badge', function () {
    expect((new Grade(['title' => 'boshqa']))->isGeneral())->toBeTrue()
        ->and((new Grade(['title' => 'Umumiy']))->badgeTitle())->toBeNull()
        ->and((new Grade(['title' => '7-sinf']))->badgeTitle())->toBe('7-sinf');
});

test('8: lesson attachments appear in my books as lesson materials', function () {
    $teacher = fixUser('teacher');
    $lesson = fixLesson(fixSection($teacher, 'Optika'), 'Linzalar darsi');
    LessonFile::create(['lesson_id' => $lesson->id, 'type' => 'file', 'title' => 'Konspekt', 'lesson_file' => 'lessons/konspekt.pdf']);

    $this->actingAs($teacher)->get(route('books.mine'))
        ->assertOk()
        ->assertSee('Dars materiallari')
        ->assertSee('Linzalar darsi');
});

test('9: subscription page warns when the teacher has only free materials', function () {
    $teacher = fixUser('teacher');
    fixSection($teacher, 'Bepul bolim');

    $this->actingAs($teacher)->get(route('teacher-subscription.index'))
        ->assertOk()
        ->assertSee("Sizda hozircha pullik bo'lim yoki kitob yo'q");

    $this->actingAs($teacher)->put(route('teacher-subscription.update'), ['subscription_price' => 30000])
        ->assertSessionHas('warning');
});

test('13: my students has a buyers tab listing purchasers', function () {
    $teacher = fixUser('teacher');
    $buyer = fixUser('student', ['name' => 'Kitobxon Vali']);
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Mexanika', 'price' => 20000]);
    TeacherEarning::factory()->create([
        'teacher_id' => $teacher->id,
        'buyer_id' => $buyer->id,
        'purchasable_id' => $book->id,
    ]);

    $this->actingAs($teacher)->get(route('teacher-students.index', ['tab' => 'xaridorlar']))
        ->assertOk()
        ->assertSee('Sotib olganlar')
        ->assertSee('Test yechganlar')
        ->assertSee('Kitobxon Vali');
});

test('15: a teacher fills the public profile and it shows on the catalog page', function () {
    $teacher = fixUser('teacher', ['name' => 'Ustoz Karim']);
    fixSection($teacher, 'Mexanika');

    $this->actingAs($teacher)->patch(route('profile.update'), [
        'name' => 'Ustoz Karim',
        'email' => $teacher->email,
        'bio' => 'Olimpiada g\'oliblarini tayyorlaganman.',
        'teaching_subject' => 'Fizika',
        'experience_years' => 12,
        'telegram_url' => 'https://t.me/ustoz_karim',
        'instagram_url' => '',
        'youtube_url' => 'https://www.youtube.com/@ustozkarim',
    ])->assertSessionHasNoErrors();

    $teacher->refresh();
    expect($teacher->experience_years)->toBe(12)
        ->and($teacher->socialLinks())->toHaveKeys(['telegram', 'youtube']);

    $this->get(route('catalog.teacher', $teacher->publicSlug()))
        ->assertOk()
        ->assertSee("O'qituvchi haqida")
        ->assertSee('Olimpiada g&#039;oliblarini tayyorlaganman.', false)
        ->assertSee('12 yillik tajriba')
        ->assertSee('https://t.me/ustoz_karim');
});

test('15: social links must point to their own site', function () {
    $teacher = fixUser('teacher');

    $this->actingAs($teacher)->patch(route('profile.update'), [
        'name' => $teacher->name,
        'email' => $teacher->email,
        'telegram_url' => 'https://evil.example.com/t.me',
    ])->assertSessionHasErrors('telegram_url');
});

test('15: students cannot set teacher profile fields', function () {
    $student = fixUser('student');

    $this->actingAs($student)->patch(route('profile.update'), [
        'name' => $student->name,
        'email' => $student->email,
        'bio' => 'Men o\'quvchiman',
    ])->assertSessionHasNoErrors();

    expect($student->fresh()->bio)->toBeNull();
});

test('15: a teacher requests a payout and the admin marks it paid', function () {
    $teacher = fixUser('teacher');
    $teacher->forceFill(['balance' => 50000])->save();
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'price' => 51500, 'amount' => 50000]);

    $this->actingAs($teacher)->post(route('teacher-wallet.payout-requests.store'), [
        'payout_amount' => 40000,
        'card_number' => '8600 1234 5678 9012',
        'card_holder' => 'KARIM USTOZ',
    ])->assertSessionHas('success');

    $request = PayoutRequest::sole();
    expect($request->card_number)->toBe('8600123456789012')
        ->and($request->maskedCard())->toBe('•••• 9012')
        ->and($request->getRawOriginal('card_number'))->not->toContain('8600123456789012');

    $this->actingAs($teacher)->get(route('teacher-wallet.index'))
        ->assertOk()
        ->assertSee('•••• 9012')
        ->assertDontSee('8600 1234 5678 9012');

    $this->actingAs($teacher)->post(route('teacher-wallet.payout-requests.store'), [
        'payout_amount' => 1000,
        'card_number' => '8600123456789012',
        'card_holder' => 'KARIM USTOZ',
    ])->assertSessionHas('error');
    expect(PayoutRequest::count())->toBe(1);

    $admin = fixUser('admin');
    $this->actingAs($admin)->get(route('admin.payouts.index'))
        ->assertOk()
        ->assertSee('8600 1234 5678 9012');

    $this->actingAs($admin)->patch(route('admin.payouts.requests.paid', $request))
        ->assertSessionHas('success');

    $request->refresh();
    expect($request->status)->toBe(PayoutRequest::STATUS_PAID)
        ->and($request->teacher_payout_id)->toBe(TeacherPayout::sole()->id)
        ->and($teacher->fresh()->balance)->toBe(10000);
});

test('15: a payout request cannot exceed the withdrawable amount and can be rejected', function () {
    $teacher = fixUser('teacher');
    $teacher->forceFill(['balance' => 5000])->save();
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'amount' => 5000]);

    $this->actingAs($teacher)->post(route('teacher-wallet.payout-requests.store'), [
        'payout_amount' => 9000,
        'card_number' => '8600123456789012',
        'card_holder' => 'KARIM',
    ])->assertSessionHasErrorsIn('payoutRequest', 'payout_amount');

    $request = PayoutRequest::factory()->create(['teacher_id' => $teacher->id, 'amount' => 5000]);
    $admin = fixUser('admin');

    $this->actingAs($admin)->patch(route('admin.payouts.requests.reject', $request), ['admin_note' => 'Karta xato'])
        ->assertSessionHas('success');

    expect($request->fresh()->status)->toBe(PayoutRequest::STATUS_REJECTED)
        ->and($teacher->fresh()->balance)->toBe(5000)
        ->and(TeacherPayout::count())->toBe(0);
});

test('15: other users cannot create payout requests', function () {
    $student = fixUser('student');

    $this->actingAs($student)->post(route('teacher-wallet.payout-requests.store'), [
        'payout_amount' => 1000,
        'card_number' => '8600123456789012',
        'card_holder' => 'X',
    ])->assertForbidden();
});

test('16: a google user without a password sets one without the current password', function () {
    $teacher = fixUser('teacher', ['google_id' => 'google-1']);
    $teacher->forceFill(['password_set_at' => null])->save();

    $this->actingAs($teacher)->get(route('profile.edit'))
        ->assertOk()
        ->assertSee("Parol o'rnatish")
        ->assertDontSee('update_password_current_password', false);

    $this->actingAs($teacher)->put(route('password.update'), [
        'password' => 'yangi-parol-123',
        'password_confirmation' => 'yangi-parol-123',
    ])->assertSessionHasNoErrors()
        ->assertSessionHas('status', 'password-set');

    $teacher->refresh();
    expect(Hash::check('yangi-parol-123', $teacher->password))->toBeTrue()
        ->and($teacher->hasPassword())->toBeTrue();
});

test('16: users with a password still need the current one', function () {
    $teacher = fixUser('teacher');

    expect($teacher->hasPassword())->toBeTrue();

    $this->actingAs($teacher)->put(route('password.update'), [
        'password' => 'yangi-parol-123',
        'password_confirmation' => 'yangi-parol-123',
    ])->assertSessionHasErrorsIn('updatePassword', 'current_password');
});
