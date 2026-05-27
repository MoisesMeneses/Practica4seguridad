<?php

namespace Tests\Feature;

use Tests\TestCase;

class CaptchaAlternativeTest extends TestCase
{
    public function test_register_page_loads(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_register_requires_captcha(): void
    {
        $response = $this->post('/register', [
            'name' => 'Moises',
            'email' => 'moises@test.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertSessionHasErrors('cf-turnstile-response');
    }
}