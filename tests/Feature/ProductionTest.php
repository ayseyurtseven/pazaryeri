<?php

test('vekil sunucu arkasında bağlantılar https olur', function () {
    $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.5'])
        ->get('http://site.test/', ['X-Forwarded-Proto' => 'https'])
        ->assertOk()->assertSee('https://site.test/sepet', false)->assertDontSee('http://site.test', false);
});
