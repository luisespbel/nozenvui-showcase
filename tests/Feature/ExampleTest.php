<?php

test('the application redirects to the wiki', function () {
    $response = $this->get('/');

    $response->assertRedirect('/docs');
});
