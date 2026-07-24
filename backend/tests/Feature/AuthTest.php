<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Illuminate\Auth\Events\Registered;
use App\Mail\WelcomeEmail;
use App\Models\User;
use Tests\TestCase;
use Illuminate\Support\Facades\RateLimiter;

class AuthTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_register()
    {
        Event::fake([Registered::class]);
        Mail::fake();

        $uniqueEmail = 'test' . time() . '@example.com';
        $response = $this->postJson('/api/register', [
            'name' => 'Test',
            'firstname' => 'Test',
            'lastname' => 'User',
            'email' => $uniqueEmail,
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['user', 'access_token', 'token_type']);

        $this->assertDatabaseHas('users', [
            'email' => $uniqueEmail,
        ]);

        Event::assertDispatched(Registered::class);
        Mail::assertSent(WelcomeEmail::class);
    }

    public function test_user_can_login()
    {
        $uniqueEmail = 'login' . time() . '@example.com';
        $user = User::factory()->create([
            'email' => $uniqueEmail,
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $uniqueEmail,
            'password' => 'password',
        ]);

        $response->assertStatus(200)
                 ->assertJsonStructure(['user', 'access_token', 'token_type']);
    }

    public function test_login_fails_with_wrong_password()
    {
        $uniqueEmail = 'wrongpw' . time() . '@example.com';
        $user = User::factory()->create([
            'email' => $uniqueEmail,
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => $uniqueEmail,
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['email']);
    }

    public function test_auth_routes_are_rate_limited()
    {
        $uniqueEmail = 'ratelimit' . time() . '@example.com';
        
        // On effectue 6 requêtes, la limite est 5 par minute
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/api/login', [
                'email' => $uniqueEmail,
                'password' => 'password',
            ]);
        }

        $response = $this->postJson('/api/login', [
            'email' => $uniqueEmail,
            'password' => 'password',
        ]);

        $response->assertStatus(429); // Too Many Requests
    }
}
