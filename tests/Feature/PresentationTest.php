<?php

test('the investor presentation opens inline in the browser without signing in', function () {
    $response = $this->get('/taqdimot');

    $response->assertOk()
        ->assertHeader('Content-Type', 'application/pdf')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    expect($response->headers->get('Content-Disposition'))->toStartWith('inline')
        ->and($response->getFile()->getSize())->toBeGreaterThan(1000);
});
