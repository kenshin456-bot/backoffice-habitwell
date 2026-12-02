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
            'password' => env('HABITWELL_ADMIN_PASSWORD'),
        ])->assertOk()->assertJsonStructure(['token', 'admin' => ['id', 'email']]);

        $this->withToken($adminLogin->json('token'))
            ->getJson('/api/backoffice/categories')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Hidrasi & Nutrisi'])
            ->assertJsonStructure(['0' => ['desc']]);
    }

    public function test_local_dashboard_origin_can_make_api_requests(): void
    {
        $this->call('OPTIONS', '/api/admin/login', [], [], [], [
            'HTTP_ORIGIN' => 'http://127.0.0.1:5500',
            'HTTP_ACCESS_CONTROL_REQUEST_METHOD' => 'POST',
            'HTTP_ACCESS_CONTROL_REQUEST_HEADERS' => 'content-type',
        ])->assertNoContent()
            ->assertHeader('Access-Control-Allow-Origin', 'http://127.0.0.1:5500');
    }

    public function test_admin_can_create_and_update_backoffice_records(): void
    {
        $this->seed();
        $adminLogin = $this->postJson('/api/admin/login', [
            'email' => env('HABITWELL_ADMIN_EMAIL', 'admin@habitwell.id'),
            'password' => env('HABITWELL_ADMIN_PASSWORD'),
        ])->assertOk();

        $this->withToken($adminLogin->json('token'))
            ->postJson('/api/backoffice/categories', [
                'name' => 'Dashboard Category',
                'slug' => 'dashboard-category',
                'desc' => 'Category description',
                'status' => 'Aktif',
            ])
            ->assertCreated()
            ->assertJsonPath('desc', 'Category description');

        $category = \App\Models\Category::where('slug', 'dashboard-category')->firstOrFail();
        $this->assertSame('Category description', $category->description);

        $this->withToken($adminLogin->json('token'))
            ->putJson('/api/backoffice/categories/'.$category->id, [
                'desc' => 'Updated description',
                'status' => 'Nonaktif',
            ])
            ->assertOk()
            ->assertJsonPath('desc', 'Updated description')
            ->assertJsonPath('status', 'Nonaktif');

        $this->assertSame('Updated description', $category->fresh()->description);

        $user = \App\Models\User::create([
            'name' => 'Dashboard User',
            'email' => 'dashboard@example.test',
            'password' => 'HabitWellTest2026!',
            'status' => 'Aktif',
        ]);

        $this->withToken($adminLogin->json('token'))
            ->putJson('/api/backoffice/users/'.$user->id, [
                'status' => 'Nonaktif',
                'habits' => 2,
            ])
            ->assertOk()
            ->assertJsonPath('status', 'Nonaktif');

        $this->assertSame('suspended', $user->fresh()->account_status);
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

    public function test_unused_payment_transaction_table_and_view_are_not_migrated(): void
    {
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasTable('payment_transactions'));
        $this->assertFalse(\Illuminate\Support\Facades\Schema::hasView('v_payment_history'));
    }
}
