<?php

test('the application returns a successful response', function () {
    $response = $this->get('/');

    $response->assertstatus(200);
});
