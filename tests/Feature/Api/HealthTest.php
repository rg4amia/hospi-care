<?php

test('api health endpoint responds with ok', function () {
    $response = $this->getJson('/api/v1/health');

    $response
        ->assertOk()
        ->assertExactJson([
            'status' => 'ok',
        ]);
});
