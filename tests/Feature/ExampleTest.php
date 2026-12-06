<?php

test('unauthenticated visitor is redirected from root to login', function () {
    $this->get('/')
        ->assertRedirect(route('login'));
});
