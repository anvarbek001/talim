<?php

use App\Enums\SuggestionStatus;
use App\Enums\SuggestionType;
use App\Jobs\NotifyTelegramAdmins;
use App\Models\Suggestion;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\Bus;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
});

function suggestionAdmin(): User
{
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    return $admin;
}

test('a logged in user can send a suggestion and admins are notified on telegram', function () {
    Bus::fake();
    $student = User::factory()->create();
    $student->assignRole('student');

    $this->actingAs($student)
        ->postJson(route('suggestions.store'), [
            'type' => 'bug',
            'message' => 'Test natijalari sahifasi ochilmayapti.',
            'page_url' => 'http://localhost/student_dashboard',
        ])
        ->assertCreated()
        ->assertJsonStructure(['message']);

    $suggestion = Suggestion::sole();
    expect($suggestion->user_id)->toBe($student->id)
        ->and($suggestion->type)->toBe(SuggestionType::Bug)
        ->and($suggestion->status)->toBe(SuggestionStatus::New);

    Bus::assertDispatchedAfterResponse(NotifyTelegramAdmins::class, fn (NotifyTelegramAdmins $job) => $job->kind === NotifyTelegramAdmins::NEW_SUGGESTION
        && $job->subjectId === $suggestion->id);
});

test('guests cannot send suggestions', function () {
    $this->postJson(route('suggestions.store'), ['type' => 'suggestion', 'message' => 'Salom dunyo'])
        ->assertUnauthorized();

    expect(Suggestion::count())->toBe(0);
});

test('suggestions are validated', function () {
    $this->actingAs(User::factory()->create())
        ->postJson(route('suggestions.store'), ['type' => 'nonsense', 'message' => 'abc'])
        ->assertJsonValidationErrors(['type', 'message']);

    expect(Suggestion::count())->toBe(0);
});

test('the suggestion button is shown in the student and teacher panels', function () {
    $this->actingAs(User::factory()->student()->create())->get(route('student_dashboard'))
        ->assertOk()
        ->assertSee('id="suggestionOpenBtn"', false);

    $this->actingAs(User::factory()->teacher()->create())->get(route('tests.index'))
        ->assertOk()
        ->assertSee('id="suggestionOpenBtn"', false);
});

test('admins see suggestions in a separate section and can change their status', function () {
    $admin = suggestionAdmin();
    $suggestion = Suggestion::factory()->bug()->create(['message' => 'Kitob yuklab olinmayapti']);
    Suggestion::factory()->resolved()->create(['message' => 'Hal qilingan eski xabar']);

    $this->actingAs($admin)->get(route('admin.suggestions.index'))
        ->assertOk()
        ->assertSee('Kitob yuklab olinmayapti')
        ->assertSee('Hal qilingan eski xabar');

    $this->actingAs($admin)->get(route('admin.suggestions.index', ['status' => 'new']))
        ->assertOk()
        ->assertSee('Kitob yuklab olinmayapti')
        ->assertDontSee('Hal qilingan eski xabar');

    $this->actingAs($admin)
        ->patch(route('admin.suggestions.status', $suggestion), ['status' => 'resolved'])
        ->assertRedirect();

    expect($suggestion->fresh()->status)->toBe(SuggestionStatus::Resolved);

    $this->actingAs($admin)->delete(route('admin.suggestions.destroy', $suggestion))->assertRedirect();
    expect(Suggestion::find($suggestion->id))->toBeNull();
});

test('non admins cannot open the admin suggestions section', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('admin.suggestions.index'))
        ->assertForbidden();
});
