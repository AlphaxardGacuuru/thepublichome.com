<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_users_can_register(): void
    {
        $response = $this->postJson('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'device_name' => 'deviceName',
        ]);

        $response->assertOk()->assertJsonPath('message', 'Account Created');
        $this->assertCount(1, User::where('email', 'test@example.com')->sole()->tokens()->get());
    }
}
