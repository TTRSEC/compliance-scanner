<?php

namespace Tests\Feature;

use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class SiteApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_site_creation_requires_url(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/sites', []);

        $response->assertStatus(422);
    }

    public function test_user_can_create_site(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/sites', [
            'url' => 'http://example.com',
            'name' => 'Example',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.user_id', $user->id);
    }

    public function test_user_only_lists_own_sites(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        Site::factory()->create(['user_id' => $userA->id]);
        Site::factory()->create(['user_id' => $userB->id]);

        Sanctum::actingAs($userA);

        $response = $this->getJson('/api/sites');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_two_users_can_register_the_same_url(): void
    {
        foreach (User::factory()->count(2)->create() as $user) {
            Sanctum::actingAs($user);

            $this->postJson('/api/sites', ['url' => 'http://93.184.216.34'])->assertStatus(201);
        }
    }
}
