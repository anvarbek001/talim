<?php

use App\Enums\FeedbackStatus;
use App\Models\Feedback;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function feedbackAdmin(): User
{
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    return $admin;
}

test('a visitor can submit feedback and it waits for moderation', function () {
    $this->post(route('feedback.store'), [
        'name' => 'Madina',
        'role' => "11-sinf o'quvchisi",
        'rating' => 5,
        'message' => 'Darslar juda tushunarli va foydali ekan.',
    ])->assertRedirect(route('welcome').'#fikr-qoldirish')
        ->assertSessionHas('feedback_success');

    $feedback = Feedback::sole();
    expect($feedback->status)->toBe(FeedbackStatus::Pending)
        ->and($feedback->rating)->toBe(5)
        ->and($feedback->user_id)->toBeNull();
});

test('a logged in user feedback is linked to their account', function () {
    $user = User::factory()->create();

    $this->actingAs($user)->post(route('feedback.store'), [
        'name' => 'Jasur',
        'rating' => 4,
        'message' => 'Testlar DTMga tayyorlanishda yordam berdi.',
    ]);

    expect(Feedback::sole()->user_id)->toBe($user->id);
});

test('feedback is validated', function () {
    $this->post(route('feedback.store'), ['name' => '', 'rating' => 9, 'message' => 'qisqa'])
        ->assertSessionHasErrors(['name', 'rating', 'message']);

    expect(Feedback::count())->toBe(0);
});

test('the honeypot field rejects bots', function () {
    $this->post(route('feedback.store'), [
        'name' => 'Bot',
        'rating' => 5,
        'message' => 'Spam xabar matni bu yerda.',
        'website' => 'http://spam.example',
    ])->assertSessionHasErrors('website');

    expect(Feedback::count())->toBe(0);
});

test('only approved feedback is shown on the welcome page', function () {
    Feedback::factory()->approved()->create(['message' => 'Tasdiqlangan ajoyib fikr']);
    Feedback::factory()->create(['message' => 'Tekshiruvdagi fikr matni']);
    Feedback::factory()->rejected()->create(['message' => 'Rad etilgan fikr matni']);

    $this->get(route('welcome'))
        ->assertOk()
        ->assertSee('Tasdiqlangan ajoyib fikr')
        ->assertDontSee('Tekshiruvdagi fikr matni')
        ->assertDontSee('Rad etilgan fikr matni');
});

test('the welcome page no longer shows made up testimonials', function () {
    $this->get(route('welcome'))
        ->assertOk()
        ->assertDontSee('Zilola, ona')
        ->assertDontSee('Jasur, talaba')
        ->assertSee("birinchi bo'lib fikringizni qoldiring", false)
        ->assertSee(route('feedback.store'), false);
});

test('an admin can list and filter feedback', function () {
    Feedback::factory()->create(['name' => 'Pending Ism']);
    Feedback::factory()->approved()->create(['name' => 'Approved Ism']);

    $this->actingAs(feedbackAdmin())
        ->get(route('admin.feedback.index', ['status' => 'pending']))
        ->assertOk()
        ->assertSee('Pending Ism')
        ->assertDontSee('Approved Ism');
});

test('an admin can approve and reject feedback', function () {
    $admin = feedbackAdmin();
    $feedback = Feedback::factory()->create();

    $this->actingAs($admin)
        ->patch(route('admin.feedback.status', $feedback), ['status' => 'approved'])
        ->assertSessionHas('success');
    expect($feedback->fresh()->status)->toBe(FeedbackStatus::Approved);

    $this->actingAs($admin)->patch(route('admin.feedback.status', $feedback), ['status' => 'rejected']);
    expect($feedback->fresh()->status)->toBe(FeedbackStatus::Rejected);
});

test('an admin can create, update and delete feedback', function () {
    $admin = feedbackAdmin();

    $this->actingAs($admin)->post(route('admin.feedback.store'), [
        'name' => 'Admin qoshgan',
        'rating' => 5,
        'message' => 'Admin tomonidan qo\'shilgan fikr',
        'status' => 'approved',
    ])->assertRedirect(route('admin.feedback.index'));

    $feedback = Feedback::sole();

    $this->actingAs($admin)->put(route('admin.feedback.update', $feedback), [
        'name' => 'Yangilangan',
        'role' => 'Ota-ona',
        'rating' => 3,
        'message' => 'Yangilangan matn',
        'status' => 'pending',
    ]);

    expect($feedback->fresh())
        ->name->toBe('Yangilangan')
        ->rating->toBe(3)
        ->status->toBe(FeedbackStatus::Pending);

    $this->actingAs($admin)->delete(route('admin.feedback.destroy', $feedback));

    expect(Feedback::count())->toBe(0);
});

test('non-admins cannot manage feedback', function () {
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');
    $feedback = Feedback::factory()->create();

    $this->actingAs($teacher)->get(route('admin.feedback.index'))->assertForbidden();
    $this->actingAs($teacher)
        ->patch(route('admin.feedback.status', $feedback), ['status' => 'approved'])
        ->assertForbidden();

    expect($feedback->fresh()->status)->toBe(FeedbackStatus::Pending);
});
