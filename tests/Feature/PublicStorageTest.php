<?php

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

test('uploaded images are served without the storage symlink', function () {
    $path = UploadedFile::fake()->image('rasm.png')->store('test-questions', 'public');

    $response = $this->get('/storage/'.$path)
        ->assertSuccessful()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('X-Content-Type-Options', 'nosniff')
        ->assertCookieMissing(config('session.cookie'));

    expect($response->headers->get('Cache-Control'))->toContain('public')->toContain('max-age=604800')
        ->and($response->headers->get('Content-Security-Policy'))->toContain('sandbox');
});

test('only existing images of the public disk are served', function (string $path) {
    Storage::disk('public')->put('.gitignore', '*');
    Storage::disk('public')->put('sahifa.html', '<!DOCTYPE html><html><script>alert(1)</script></html>');

    $this->get('/storage/'.$path)->assertNotFound();
})->with(['test-questions/yoq.png', '.gitignore', 'sahifa.html', '../../../.env', '..%2F..%2F..%2F.env', 'test-questions']);
