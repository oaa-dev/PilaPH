<?php

use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

describe('authentication endpoint', function () {

    it('registers a new user and returns tokens', function () {
        $payload = [
            'firstname' => 'Juan',
            'middlename' => 'Santos',
            'lastname' => 'Dela Cruz',
            'email' => 'juan@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'address' => '123 Rizal St., Manila',
            'birthday' => '1995-05-20',
        ];

        $response = $this->postJson('/api/v1/register', $payload);

        $response
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Register successfully!')
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'access_token',
                    'refresh_token',
                    'expires_in',
                ],
            ]);

        $this->assertDatabaseHas('users', ['email' => 'juan@example.com']);
        $this->assertDatabaseHas('profiles', [
            'firstname' => 'Juan',
            'middlename' => 'Santos',
            'lastname' => 'Dela Cruz',
        ]);
    });

    it('logs in an existing user with valid credentials', function () {
        User::factory()->create([
            'email' => 'juan@example.com',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'juan@example.com',
            'password' => 'password123',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Login Successful')
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'access_token',
                    'refresh_token',
                    'expires_in',
                ],
            ]);

        $this->assertDatabaseHas('users', [
            'email' => 'juan@example.com',
        ]);
        expect(User::where('email', 'juan@example.com')->first()->last_login_at)
            ->not->toBeNull();
    });

    it('returns the authenticated user on /me', function () {
        $user = User::factory()->create();

        Sanctum::actingAs($user, ['*']);

        $response = $this->getJson('/api/v1/me');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'User data retreived successfully')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email);
    });

    it('logs out an authenticated user and revokes the access token', function () {
        $user = User::factory()->create();
        $token = $user->createToken('access_token', ['*']);

        $response = $this->withHeader('Authorization', 'Bearer '.$token->plainTextToken)
            ->postJson('/api/v1/logout');

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Logout successfully!');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);
    });

    it("updates the authenticated user's profile and syncs users.name", function () {
        $user = User::factory()->create(['name' => 'Juan Santos Dela Cruz']);

        Profile::create([
            'user_id' => $user->id,
            'firstname' => 'Juan',
            'middlename' => 'Santos',
            'lastname' => 'Dela Cruz',
            'address' => '123 Rizal St., Manila',
        ]);

        Sanctum::actingAs($user, ['*']);

        $response = $this->patchJson('/api/v1/profile', [
            'firstname' => 'Pedro',
            'lastname' => 'Penduko',
            'address' => '456 Mabini St.',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Profile updated successfully')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.email', $user->email);

        $this->assertDatabaseHas('profiles', [
            'user_id' => $user->id,
            'firstname' => 'Pedro',
            'middlename' => 'Santos',
            'lastname' => 'Penduko',
            'address' => '456 Mabini St.',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Pedro Santos Penduko',
        ]);
    });

    it('rejects unauthenticated profile updates', function () {
        $response = $this->patchJson('/api/v1/profile', [
            'firstname' => 'Pedro',
            'lastname' => 'Penduko',
        ]);

        $response->assertUnauthorized();
    });
});
