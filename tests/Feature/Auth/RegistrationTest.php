<?php

test('registration is disabled', function () {
    $this->get('/register')->assertStatus(404);
});
