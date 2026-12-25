<?php

namespace Tests\Feature;

use App\Models\GeneratedDocument;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class DocumentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_document_type_validation(): void
    {
        $user = User::factory()->create();
        $site = Site::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/documents/generate', [
            'site_id' => $site->id,
            'type' => 'invalid',
        ]);

        $response->assertStatus(422);
    }

    public function test_generate_kvkk_document(): void
    {
        $user = User::factory()->create();
        $site = Site::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/documents/generate', [
            'site_id' => $site->id,
            'type' => 'kvkk',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.type', 'kvkk');

        $this->assertDatabaseHas('generated_documents', [
            'site_id' => $site->id,
            'type' => 'kvkk',
        ]);
    }

    public function test_user_cannot_generate_for_other_users_site(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $siteB = Site::factory()->create(['user_id' => $userB->id]);
        Sanctum::actingAs($userA);

        $response = $this->postJson('/api/documents/generate', [
            'site_id' => $siteB->id,
            'type' => 'kvkk',
        ]);

        $response->assertStatus(403);
    }
}
