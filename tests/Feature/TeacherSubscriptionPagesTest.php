<?php

use App\Models\Purchase;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function subscriptionTeacher(int $price = 0): User
{
    $teacher = User::factory()->teacher()->create(['subscription_price' => $price]);
    $teacher->assignRole('teacher');

    return $teacher;
}

function subscriptionStudent(int $balance = 0): User
{
    $student = User::factory()->student()->create();
    $student->forceFill(['balance' => $balance])->save();
    $student->assignRole('student');

    return $student;
}

test('a teacher sets the monthly subscription price from the Obuna page', function () {
    $teacher = subscriptionTeacher();

    $this->actingAs($teacher)
        ->get(route('teacher-subscription.index'))
        ->assertOk()
        ->assertSee("Obuna o'chirilgan");

    $this->actingAs($teacher)
        ->put(route('teacher-subscription.update'), ['subscription_price' => 30000])
        ->assertRedirect(route('teacher-subscription.index'));

    expect($teacher->fresh()->subscription_price)->toBe(30000);
});

test('the subscription price cannot be negative', function () {
    $teacher = subscriptionTeacher(10000);

    $this->actingAs($teacher)
        ->put(route('teacher-subscription.update'), ['subscription_price' => -5])
        ->assertSessionHasErrors('subscription_price');

    expect($teacher->fresh()->subscription_price)->toBe(10000);
});

test('students cannot open the teacher subscription page', function () {
    $this->actingAs(subscriptionStudent())
        ->get(route('teacher-subscription.index'))
        ->assertRedirect(route('student_dashboard'));
});

test('the teacher sees their subscribers', function () {
    $teacher = subscriptionTeacher(25000);
    $student = subscriptionStudent(50000);
    $student->update(['name' => 'Obunachi Talaba']);

    $this->actingAs($student)->post(route('student-purchases.store', ['teacher', $teacher->id]));

    $this->actingAs($teacher)
        ->get(route('teacher-subscription.index'))
        ->assertOk()
        ->assertSee('Obunachi Talaba')
        ->assertSee('Faol');
});

test('students see teachers with their subscription price and can subscribe from there', function () {
    $teacher = subscriptionTeacher(20000);
    $teacher->update(['name' => 'Obunali Ustoz']);
    $freeTeacher = subscriptionTeacher(0);
    $student = subscriptionStudent(50000);

    $this->actingAs($student)
        ->get(route('student-teachers.index'))
        ->assertOk()
        ->assertSee('Obunali Ustoz')
        ->assertSee("20 000 so'm/oy")
        ->assertSee(route('student-purchases.store', ['teacher', $teacher->id]), false)
        ->assertDontSee(route('student-purchases.store', ['teacher', $freeTeacher->id]), false);

    $this->actingAs($student)
        ->from(route('student-teachers.index'))
        ->post(route('student-purchases.store', ['teacher', $teacher->id]))
        ->assertRedirect(route('student-teachers.index'));

    expect($student->fresh()->balance)->toBe(30000);

    $this->actingAs($student)
        ->get(route('student-teachers.index'))
        ->assertSee('Obuna faol');
});

test('a student without enough balance is told to top up', function () {
    $teacher = subscriptionTeacher(20000);
    $student = subscriptionStudent(0);

    $this->actingAs($student)
        ->from(route('student-teachers.index'))
        ->post(route('student-purchases.store', ['teacher', $teacher->id]))
        ->assertRedirect(route('student-teachers.index'));

    $this->actingAs($student)
        ->get(route('student-teachers.index'))
        ->assertSee("Hisobni to'ldirish");

    expect(Purchase::count())->toBe(0);
});

test('both panels link to the subscription pages', function () {
    $this->actingAs(subscriptionTeacher())
        ->get(route('dashboard'))
        ->assertSee(route('teacher-subscription.index'), false);

    $this->actingAs(subscriptionStudent())
        ->get(route('student_dashboard'))
        ->assertSee(route('student-teachers.index'), false);
});
