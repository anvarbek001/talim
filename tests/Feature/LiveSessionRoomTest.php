<?php

use App\Models\Group;
use App\Models\LiveSession;
use App\Models\User;

function makeLiveSession(User $teacher): LiveSession
{
    $group = Group::create(['teacher_id' => $teacher->id, 'name' => 'Matematika']);

    return LiveSession::create([
        'group_id' => $group->id,
        'teacher_id' => $teacher->id,
        'title' => 'Moddalar',
        'status' => 'live',
    ]);
}

test('the live room renders the youtube style stage with fullscreen controls', function () {
    $teacher = User::factory()->create();
    $liveSession = makeLiveSession($teacher);

    $response = $this->actingAs($teacher)->get(route('live-sessions.room', $liveSession));

    $response->assertOk();
    $response->assertSee('id="stage-main"', false);
    $response->assertSee('id="stage-fs-btn"', false);
    $response->assertSee('id="btn-fullscreen"', false);
    $response->assertSee('id="participants-close"', false);
    $response->assertSee('id="btn-end"', false);
});

test('a group member sees the fullscreen control but not the end button', function () {
    $teacher = User::factory()->create();
    $student = User::factory()->create();
    $liveSession = makeLiveSession($teacher);
    $liveSession->group->groupMembers()->create(['user_id' => $student->id]);

    $response = $this->actingAs($student)->get(route('live-sessions.room', $liveSession));

    $response->assertOk();
    $response->assertSee('id="btn-fullscreen"', false);
    $response->assertSee('id="btn-hand"', false);
    $response->assertDontSee('id="btn-end"', false);
});

test('cameras are capped at 720p to save LiveKit traffic', function () {
    expect(file_get_contents(public_path('js/live-room.js')))
        ->toContain('VideoPresets.h720.resolution')
        ->not->toContain('VideoPresets.h1080');
});
