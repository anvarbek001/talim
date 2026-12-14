<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

test('lazy loading is prevented outside production so N+1 queries fail the tests', function () {
    expect(Model::preventsLazyLoading())->toBeTrue();
});

test('test attempts have composite indexes for student statistics and teacher results', function () {
    $indexes = collect(Schema::getIndexes('test_attempts'))->pluck('columns', 'name');

    expect($indexes['test_attempts_user_status_submitted_index'] ?? null)->toBe(['user_id', 'status', 'submitted_at'])
        ->and($indexes['test_attempts_testable_status_index'] ?? null)->toBe(['testable_type', 'testable_id', 'status']);
});

test('bootstrap, icons and fonts are served locally instead of from a CDN', function (string $file) {
    expect(public_path('vendor/'.$file))->toBeFile();
})->with([
    'bootstrap-5.3.3/bootstrap.min.css',
    'bootstrap-5.3.3/bootstrap.bundle.min.js',
    'bootstrap-5.0.2/bootstrap.min.css',
    'bootstrap-5.0.2/bootstrap.bundle.min.js',
    'bootstrap-icons-1.11.3/bootstrap-icons.min.css',
    'bootstrap-icons-1.11.3/fonts/bootstrap-icons.woff2',
    'fonts/fonts.css',
]);

test('every font file referenced by the local font stylesheet exists', function () {
    preg_match_all('/url\(([^)]+\.woff2)\)/', file_get_contents(public_path('vendor/fonts/fonts.css')), $matches);

    expect($matches[1])->not->toBeEmpty();
    foreach (array_unique($matches[1]) as $font) {
        expect(public_path('vendor/fonts/'.$font))->toBeFile();
    }
});

test('the welcome page and teacher panel load bootstrap and fonts from local files', function () {
    $this->seed(RolePermissionSeeder::class);
    $teacher = User::factory()->create();
    $teacher->assignRole('teacher');

    foreach ([$this->get(route('welcome')), $this->actingAs($teacher)->get(route('dashboard'))] as $response) {
        $response->assertOk()
            ->assertSee('vendor/fonts/fonts.css', false)
            ->assertSee('bootstrap-icons.min.css', false)
            ->assertDontSee('fonts.googleapis.com', false)
            ->assertDontSee('cdn.jsdelivr.net/npm/bootstrap', false)
            ->assertDontSee('popper.min.js', false);
    }
});
