<?php

test('returns a successful login page response', function () {
    $response = $this->get('/login');

    $response->assertOk();
});