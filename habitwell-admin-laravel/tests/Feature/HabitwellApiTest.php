<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HabitwellApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_token_can_read_dashboard_catalog(): void
    {
        $this->seed();

        $adminLogin = $this->postJson('/api/admin/login', [
            'email' => env('HABITWELL_ADMIN_EMAIL', 'admin@habitwell.id'),
            'password' => env('HABITWELL_ADMIN_PASSWORD', 'change-this-password'),
        ])->assertOk()->assertJsonStructure(['token', 'admin' => ['id', 'email']]);

        $this->withToken($adminLogin->json('token'))
            ->getJson('/api/backoffice/categories')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Hidrasi & Nutrisi'])
            ->assertJsonStructure(['0' => ['desc']]);
    }

    public function test_frontoffice_user_can_create_habits_but_cannot_access_backoffice(): void
    {
        $this->seed();
        $userRegistration = $this->postJson('/api/frontoffice/register', [
            'name' => 'Test HabitWell User',
            'email' => 'frontoffice@example.test',
            'password' => 'HabitWellTest2026!',
            'password_confirmation' => 'HabitWellTest2026!',
        ])->assertCreated()->assertJsonStructure(['token', 'user' => ['id', 'email']]);

        $userToken = $userRegistration->json('token');

        $this->withToken($userToken)
            ->postJson('/api/frontoffice/habits', [
                'name' => 'Minum air',
                'cat' => 'Hidrasi & Nutrisi',
                'target' => 1,
            ])
            ->assertCreated()
            ->assertJsonPath('email', 'frontoffice@example.test');

        $this->withToken($userToken)
            ->getJson('/api/backoffice/categories')
            ->assertForbidden();
    }

    public function test_frontoffice_catalog_returns_only_seeded_public_content(): void
    {
        $this->seed();
        $this->getJson('/api/frontoffice/catalog')
            ->assertOk()
            ->assertJsonCount(5, 'categories')
            ->assertJsonCount(6, 'achievements')
            ->assertJsonCount(3, 'contents');
    }
}
