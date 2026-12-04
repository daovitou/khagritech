<?php

test('root redirects to default locale home', function () {
    $response = $this->get('/');

    $response->assertRedirect('/km');
});
