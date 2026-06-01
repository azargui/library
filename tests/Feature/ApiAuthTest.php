<?php

use App\Models\User;

describe('Register', function () {

    it('creates a user and returns a token', function () {
        $this->postJson('/api/register', [
            'name'                  => 'Alice',
            'email'                 => 'alice@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertStatus(201)
            ->assertJsonStructure(['token']);

        $this->assertDatabaseHas('users', ['email' => 'alice@example.com']);
    });

    it('returns 422 when email is already taken', function () {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->postJson('/api/register', [
            'name'                  => 'Bob',
            'email'                 => 'taken@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });

    it('returns 422 when password confirmation does not match', function () {
        $this->postJson('/api/register', [
            'name'                  => 'Carol',
            'email'                 => 'carol@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'wrong',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    });

    it('returns 422 when required fields are missing', function () {
        $this->postJson('/api/register', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    });

    it('returns 422 when email format is invalid', function () {
        $this->postJson('/api/register', [
            'name'                  => 'Dave',
            'email'                 => 'not-an-email',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });
});

describe('Login', function () {

    it('returns a token with correct credentials', function () {
        $user = User::factory()->create(['password' => bcrypt('secret123')]);

        $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'secret123',
        ])
            ->assertOk()
            ->assertJsonStructure(['token']);
    });

    it('returns 422 with wrong password', function () {
        $user = User::factory()->create(['password' => bcrypt('secret123')]);

        $this->postJson('/api/login', [
            'email'    => $user->email,
            'password' => 'wrongpassword',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });

    it('returns 422 for unknown email', function () {
        $this->postJson('/api/login', [
            'email'    => 'nobody@example.com',
            'password' => 'password123',
        ])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    });

    it('returns 422 when fields are missing', function () {
        $this->postJson('/api/login', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    });
});

describe('Logout', function () {

    it('deletes the current access token', function () {
        $user        = User::factory()->create();
        $newToken    = $user->createToken('api-token');
        $plainText   = $newToken->plainTextToken;
        $tokenId     = $newToken->accessToken->id;

        $this->withToken($plainText)
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJson(['message' => 'Logged out successfully']);

        // Token row must be gone from the database
        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenId]);
    });

    it('returns 401 when not authenticated', function () {
        $this->postJson('/api/logout')
            ->assertUnauthorized();
    });
});

// ── GET /api/user ─────────────────────────────────────────────────────────────

describe('GET /api/user', function () {

    it('returns the authenticated user data', function () {
        $user = User::factory()->create();

        $this->actingAs($user, 'sanctum')
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonFragment([
                'id'    => $user->id,
                'email' => $user->email,
                'name'  => $user->name,
            ]);
    });

    it('returns 401 when not authenticated', function () {
        $this->getJson('/api/user')
            ->assertUnauthorized();
    });
});
