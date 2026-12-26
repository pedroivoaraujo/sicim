<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthSanctumTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials_and_receive_sanctum_token(): void
    {
        $user = User::factory()->create([
            'email' => 'curador@sicim.local',
            'password' => 'senha-segura-123',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'curador@sicim.local',
            'password' => 'senha-segura-123',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'token',
                'user' => ['id', 'name', 'email'],
            ])
            ->assertJsonPath('user.id', $user->id)
            ->assertJsonPath('user.email', 'curador@sicim.local');
    }

    public function test_login_rejects_invalid_credentials_with_422(): void
    {
        User::factory()->create([
            'email' => 'curador@sicim.local',
            'password' => 'senha-correta',
        ]);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'curador@sicim.local',
            'password' => 'senha-errada',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_authenticated_user_can_fetch_profile_and_logout_revokes_token(): void
    {
        $user = User::factory()->create([
            'email' => 'curador@sicim.local',
            'password' => 'senha-segura-123',
        ]);

        $token = $user->createToken('test-token')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'curador@sicim.local');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/auth/logout')
            ->assertOk();

        // Limpa o cache do guard para validar a revogação real do token no banco
        $this->app['auth']->forgetGuards();

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/auth/me')
            ->assertUnauthorized();
    }

    public function test_me_endpoint_requires_authentication(): void
    {
        $this->getJson('/api/auth/me')->assertUnauthorized();
    }
}
