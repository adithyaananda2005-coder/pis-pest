<?php

test('route utama redirect ke login untuk tamu', function () {
    $response = $this->get('/');
    $response->assertStatus(302);
    $response->assertRedirect('/login');
});