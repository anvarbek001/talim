<?php

use App\Models\AllAccessPlan;
use App\Models\ClickTransaction;
use App\Models\DtmTest;
use App\Models\Grade;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Science;
use App\Models\User;
use App\Services\ClickPaymentService;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    config(['services.click.service_id' => '1', 'services.click.merchant_id' => '1', 'services.click.secret_key' => 'secret']);
    $this->travelTo('2026-12-10 10:00:00');

    $this->teacher = User::factory()->teacher()->create(['subscription_price' => 20000]);
    $this->teacher->assignRole('teacher');
    $this->student = User::factory()->student()->create();
    $this->student->assignRole('student');
    $this->student->forceFill(['balance' => 500000])->save();
});

/**
 * Click'ning "complete" so'rovi — to'lov muvaffaqiyatli o'tgan holat.
 */
function completeMonthsPayment(ClickTransaction $transaction): array
{
    $params = [
        'click_trans_id' => '77', 'merchant_trans_id' => (string) $transaction->id, 'merchant_prepare_id' => (string) $transaction->id,
        'amount' => $transaction->amount, 'action' => 1, 'sign_time' => '2026-12-10 10:00:00', 'error' => 0,
    ];
    $params['sign_string'] = md5('77'.'1'.'secret'.$transaction->id.$transaction->id.$transaction->amount.'1'.$params['sign_time']);

    return app(ClickPaymentService::class)->complete($params);
}

test('a student subscribes to a teacher for several months from the balance', function () {
    $this->actingAs($this->student)
        ->post(route('student-purchases.store', ['teacher', $this->teacher->id]), ['months' => 5])
        ->assertSessionHas('success');

    $purchase = Purchase::sole();
    expect($purchase->expires_at->toDateString())->toBe('2027-05-10')
        ->and($purchase->price)->toBe(100000)
        ->and($this->student->fresh()->balance)->toBe(400000)
        ->and(Sale::sole()->price)->toBe(100000)
        ->and((int) $this->teacher->fresh()->balance)->toBe(97000);
});

test('without a month count the purchase is for one month', function () {
    $this->actingAs($this->student)->post(route('student-purchases.store', ['teacher', $this->teacher->id]));

    expect(Purchase::sole()->expires_at->toDateString())->toBe('2027-01-10')
        ->and($this->student->fresh()->balance)->toBe(480000);
});

test('the balance must cover all chosen months', function () {
    $this->student->forceFill(['balance' => 50000])->save();

    $this->actingAs($this->student)
        ->post(route('student-purchases.store', ['teacher', $this->teacher->id]), ['months' => 3])
        ->assertSessionHas('error');

    expect(Purchase::count())->toBe(0)->and($this->student->fresh()->balance)->toBe(50000);
});

test('an invalid month count is rejected on both payment ways', function (mixed $months) {
    $this->actingAs($this->student);
    $this->post(route('student-purchases.store', ['teacher', $this->teacher->id]), ['months' => $months])->assertSessionHasErrors('months');
    $this->post(route('click.pay', ['teacher', $this->teacher->id]), ['months' => $months])->assertSessionHasErrors('months');

    expect(Purchase::count())->toBe(0)->and(ClickTransaction::count())->toBe(0);
})->with([0, -2, 37, '1.5', 'abc', '']);

test('a teacher pays for several premium months with click', function () {
    $plan = AllAccessPlan::current();

    $this->actingAs($this->teacher)->post(route('click.pay', ['all_access', $plan->id]), ['months' => 3])->assertRedirect();

    $transaction = ClickTransaction::sole();
    expect((int) $transaction->amount)->toBe($plan->price * 3)->and($transaction->months)->toBe(3);

    expect(completeMonthsPayment($transaction)['error'])->toBe(0)
        ->and(Purchase::sole()->expires_at->toDateString())->toBe('2027-03-10');
});

test('a second click payment adds its months instead of being lost', function () {
    $this->actingAs($this->student);
    $this->post(route('click.pay', ['teacher', $this->teacher->id]), ['months' => 6]);
    $this->post(route('click.pay', ['teacher', $this->teacher->id]), ['months' => 1]);

    ClickTransaction::orderBy('id')->get()->each(fn (ClickTransaction $transaction) => completeMonthsPayment($transaction));

    expect(Purchase::sole()->expires_at->toDateString())->toBe('2027-07-10');
});

test('buying again while the subscription is active does not charge twice', function () {
    $this->actingAs($this->student);
    $this->post(route('student-purchases.store', ['teacher', $this->teacher->id]), ['months' => 2]);
    $this->post(route('student-purchases.store', ['teacher', $this->teacher->id]), ['months' => 2]);

    expect($this->student->fresh()->balance)->toBe(460000)
        ->and(Purchase::sole()->expires_at->toDateString())->toBe('2027-02-10');
});

test('one-time tests ignore the month count', function () {
    $science = Science::create(['title' => 'Matematika']);
    $test = DtmTest::create([
        'user_id' => $this->teacher->id, 'title' => 'DTM', 'price' => 10000, 'duration_minutes' => 60,
        'grade_id' => Grade::create(['title' => '11-sinf'])->id,
        'block1_science_id' => $science->id, 'block2_science_id' => $science->id,
    ]);

    $this->actingAs($this->student)->post(route('student-purchases.store', ['dtm', $test->id]), ['months' => 4]);

    expect(Purchase::sole()->expires_at)->toBeNull()->and($this->student->fresh()->balance)->toBe(490000);
});

test('the month picker is shown where subscriptions are sold', function () {
    $this->actingAs($this->student)->get(route('student-teachers.index'))->assertOk()
        ->assertSee('name="months"', false)->assertSee('data-price="20000"', false);
    $this->actingAs($this->teacher)->get(route('teacher-plans.index'))->assertOk()
        ->assertSee('data-price="'.AllAccessPlan::current()->price.'"', false);
});
