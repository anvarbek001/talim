<?php

use App\Models\Book;
use App\Models\ClickTransaction;
use App\Models\GamePlan;
use App\Models\TeacherEarning;
use App\Models\TeacherPayout;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function earningUser(string $role, int $balance = 0, array $attributes = []): User
{
    $user = User::factory()->create($attributes);
    $user->forceFill(['balance' => $balance])->save();
    $user->assignRole($role);

    return $user;
}

test('a student buying a teacher book credits the teacher balance', function () {
    $teacher = earningUser('teacher');
    $student = earningUser('student', 50000);
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Fizika', 'price' => 20000]);

    $this->actingAs($student)
        ->post(route('student-purchases.store', ['book', $book->id]))
        ->assertSessionHas('success');

    expect($student->fresh()->balance)->toBe(30000)
        ->and($teacher->fresh()->balance)->toBe(19400);

    $earning = TeacherEarning::sole();
    expect($earning->teacher_id)->toBe($teacher->id)
        ->and($earning->buyer_id)->toBe($student->id)
        ->and($earning->price)->toBe(20000)
        ->and($earning->amount)->toBe(19400)
        ->and($earning->source)->toBe(TeacherEarning::SOURCE_BALANCE);
});

test('a teacher subscription purchase credits that teacher', function () {
    $teacher = earningUser('teacher', 0, ['subscription_price' => 30000]);
    $student = earningUser('student', 30000);

    $this->actingAs($student)->post(route('student-purchases.store', ['teacher', $teacher->id]));

    expect($teacher->fresh()->balance)->toBe(29100)
        ->and(TeacherEarning::sole()->purchasable_type)->toBe(User::class);
});

test('an extra platform commission is configurable', function () {
    config(['payments.platform_commission_percent' => 17]);
    $teacher = earningUser('teacher');
    $student = earningUser('student', 10000);
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Kimyo', 'price' => 10000]);

    $this->actingAs($student)->post(route('student-purchases.store', ['book', $book->id]));

    expect($teacher->fresh()->balance)->toBe(8000)
        ->and(TeacherEarning::sole()->price)->toBe(10000);
});

test('platform plans bought by a teacher do not create earnings', function () {
    $teacher = earningUser('teacher', 100000);
    $plan = GamePlan::current();

    $this->actingAs($teacher)
        ->post(route('student-purchases.store', ['game_plan', $plan->id]))
        ->assertSessionHas('success');

    expect($teacher->fresh()->balance)->toBe(100000 - $plan->price)
        ->and(TeacherEarning::count())->toBe(0);
});

test('a click purchase of a teacher book credits the teacher', function () {
    config([
        'services.click.service_id' => 'test_service',
        'services.click.secret_key' => 'test_secret',
    ]);
    $teacher = earningUser('teacher');
    $student = earningUser('student');
    $book = Book::create(['user_id' => $teacher->id, 'title' => 'Tarix', 'price' => 15000]);
    $transaction = ClickTransaction::create([
        'user_id' => $student->id,
        'type' => 'purchase',
        'purchasable_type' => Book::class,
        'purchasable_id' => $book->id,
        'amount' => 15000,
        'status' => 'pending',
    ]);

    $params = [
        'click_trans_id' => '777',
        'service_id' => 'test_service',
        'merchant_trans_id' => (string) $transaction->id,
        'merchant_prepare_id' => (string) $transaction->id,
        'amount' => '15000',
        'action' => '1',
        'error' => '0',
        'sign_time' => now()->format('Y-m-d H:i:s'),
    ];
    $params['sign_string'] = md5('777test_servicetest_secret'.$transaction->id.$transaction->id.'150001'.$params['sign_time']);

    $this->post(route('click.complete'), $params)->assertJson(['error' => 0]);

    expect($teacher->fresh()->balance)->toBe(14550)
        ->and(TeacherEarning::sole()->source)->toBe(TeacherEarning::SOURCE_CLICK);
});

test('a teacher sees balance, top-up form and sales on the wallet page', function () {
    $teacher = earningUser('teacher', 12000);
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'amount' => 12000, 'price' => 12000]);

    $this->actingAs($teacher)
        ->get(route('teacher-wallet.index'))
        ->assertOk()
        ->assertSee('Hisobim')
        ->assertSee(route('click.topup'), false)
        ->assertSee('12 000');
});

test('students cannot open the teacher wallet page', function () {
    $this->actingAs(earningUser('student'))
        ->get(route('teacher-wallet.index'))
        ->assertRedirect(route('student_dashboard'));
});

test('a teacher top-up returns to the wallet page after click checkout', function () {
    $teacher = earningUser('teacher');

    $this->actingAs($teacher)->post(route('click.topup'), ['amount' => 10000]);

    expect(ClickTransaction::sole()->return_url)->toBe(route('teacher-wallet.index'));
});

test('an admin sees teacher earnings and records a payout', function () {
    $admin = earningUser('admin');
    $teacher = earningUser('teacher', 40000, ['name' => 'Ali Valiyev']);
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'amount' => 40000, 'price' => 40000]);

    $this->actingAs($admin)
        ->get(route('admin.payouts.index'))
        ->assertOk()
        ->assertSee('Ali Valiyev')
        ->assertSee('40 000');

    $this->actingAs($admin)
        ->post(route('admin.payouts.store', $teacher), ['amount' => 25000, 'note' => 'Karta'])
        ->assertSessionHas('success');

    expect($teacher->fresh()->balance)->toBe(15000);

    $payout = TeacherPayout::sole();
    expect($payout->amount)->toBe(25000)
        ->and($payout->admin_id)->toBe($admin->id)
        ->and($payout->note)->toBe('Karta');
});

test('an admin cannot pay out more than the unpaid earnings', function () {
    $admin = earningUser('admin');
    $teacher = earningUser('teacher', 50000);
    TeacherEarning::factory()->create(['teacher_id' => $teacher->id, 'amount' => 10000, 'price' => 10000]);

    $this->actingAs($admin)
        ->post(route('admin.payouts.store', $teacher), ['amount' => 20000])
        ->assertSessionHas('error');

    expect($teacher->fresh()->balance)->toBe(50000)
        ->and(TeacherPayout::count())->toBe(0);
});

test('non-admins cannot open the teacher payouts page', function () {
    $this->actingAs(earningUser('teacher'))
        ->get(route('admin.payouts.index'))
        ->assertForbidden();
});
