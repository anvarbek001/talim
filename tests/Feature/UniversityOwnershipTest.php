<?php

use App\Models\Baho;
use App\Models\Course;
use App\Models\Dars;
use App\Models\Fan;
use App\Models\Guruh;
use App\Models\Student;
use App\Models\University;
use App\Models\User;

/**
 * @return array{owner: User, intruder: User, guruh: Guruh, fan: Fan, dars: Dars, student: Student}
 */
function makeUniversityFixture(): array
{
    $university = University::factory()->create();
    $owner = User::factory()->create(['university_id' => $university->id]);
    $intruder = User::factory()->create(['university_id' => $university->id]);
    $course = Course::create(['title' => '1-kurs']);

    $guruh = Guruh::create(['user_id' => $owner->id, 'course_id' => $course->id, 'title' => 'A-1']);
    $fan = Fan::create(['user_id' => $owner->id, 'guruh_id' => $guruh->id, 'title' => 'Matematika']);
    $dars = Dars::create([
        'user_id' => $owner->id, 'course_id' => $course->id, 'guruh_id' => $guruh->id,
        'fan_id' => $fan->id, 'title' => '1-dars',
    ]);
    $student = Student::create([
        'user_id' => $owner->id, 'course_id' => $course->id, 'guruh_id' => $guruh->id, 'name' => 'Ali',
    ]);

    return compact('owner', 'intruder', 'guruh', 'fan', 'dars', 'student');
}

test('a university user cannot view another user\'s fan', function () {
    $f = makeUniversityFixture();

    $this->actingAs($f['intruder'])->get(route('fans.show', $f['fan']))->assertForbidden();
    $this->actingAs($f['owner'])->get(route('fans.show', $f['fan']))->assertOk();
});

test('a university user cannot add or delete lessons in another user\'s fan', function () {
    $f = makeUniversityFixture();

    $this->actingAs($f['intruder'])
        ->post(route('fans.darslar.store', $f['fan']), ['title' => 'Begona dars'])
        ->assertForbidden();

    $this->actingAs($f['intruder'])
        ->delete(route('darslar.destroy', $f['dars']))
        ->assertForbidden();

    expect(Dars::where('fan_id', $f['fan']->id)->count())->toBe(1);
});

test('a university user cannot grade students in another user\'s fan', function () {
    $f = makeUniversityFixture();

    $this->actingAs($f['intruder'])
        ->post(route('fans.bahos.store', $f['fan']), [
            'dars_id' => $f['dars']->id,
            'bahos' => [$f['student']->id => 2],
        ])
        ->assertForbidden();

    expect(Baho::count())->toBe(0);

    $this->actingAs($f['owner'])
        ->post(route('fans.bahos.store', $f['fan']), [
            'dars_id' => $f['dars']->id,
            'bahos' => [$f['student']->id => 5],
        ])
        ->assertRedirect();

    expect(Baho::where('student_id', $f['student']->id)->value('baho'))->toBe(5);
});

test('a university user cannot attach a fan to another user\'s guruh', function () {
    $f = makeUniversityFixture();

    $this->actingAs($f['intruder'])
        ->post(route('fans.store'), ['guruh_id' => $f['guruh']->id, 'title' => 'Begona fan'])
        ->assertSessionHasErrors('guruh_id');

    expect(Fan::where('user_id', $f['intruder']->id)->exists())->toBeFalse();
});

test('a university user cannot update another user\'s guruh', function () {
    $f = makeUniversityFixture();

    $this->actingAs($f['intruder'])
        ->put(route('guruhs.update', $f['guruh']), ['course_id' => $f['guruh']->course_id, 'title' => 'Buzildi'])
        ->assertForbidden();

    expect($f['guruh']->fresh()->title)->toBe('A-1');
});

test('saving grades inserts new ones, updates changed ones and removes cleared ones', function () {
    $f = makeUniversityFixture();
    $second = Student::create([
        'user_id' => $f['owner']->id, 'course_id' => $f['guruh']->course_id, 'guruh_id' => $f['guruh']->id, 'name' => 'Vali',
    ]);
    $save = fn (array $bahos) => $this->actingAs($f['owner'])
        ->post(route('fans.bahos.store', $f['fan']), ['dars_id' => $f['dars']->id, 'bahos' => $bahos])
        ->assertRedirect();

    $save([$f['student']->id => 5, $second->id => 3]);
    expect(Baho::where('dars_id', $f['dars']->id)->orderBy('student_id')->pluck('baho')->all())->toBe([5, 3]);

    $save([$f['student']->id => 4, $second->id => '']);

    expect(Baho::where('dars_id', $f['dars']->id)->count())->toBe(1);
    expect(Baho::where('student_id', $f['student']->id)->value('baho'))->toBe(4);
});

test('the guruh list shows student counts without loading every student', function () {
    $f = makeUniversityFixture();
    foreach (range(1, 6) as $i) {
        Student::create([
            'user_id' => $f['owner']->id, 'course_id' => $f['guruh']->course_id, 'guruh_id' => $f['guruh']->id, 'name' => "Talaba {$i}",
        ]);
    }

    $this->actingAs($f['owner'])->get(route('guruhs.index'))
        ->assertOk()
        ->assertSee('7 ta')
        ->assertSee('+2');
});
