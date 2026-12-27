<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password')]);

        $response = $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'password',
            'device_name' => 'deviceName',
        ]);

        $response->assertOk()->assertJsonPath('message', 'Logged in');
        $this->assertCount(1, $user->tokens()->get());
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password')]);

        $this->postJson('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
            'device_name' => 'deviceName',
        ])->assertUnprocessable();

        $this->assertCount(0, $user->tokens()->get());
    }
}
