<?php

use Inertia\Testing\AssertableInertia as Assert;

test('the home route renders the Home Inertia page', function () {
    $this->withoutVite();
    $response = $this->get('/')
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->component('Home'));
});
