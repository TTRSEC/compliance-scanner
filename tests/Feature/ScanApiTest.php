<?php

namespace Tests\Feature;

use App\Models\Scan;
use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ScanApiTest extends TestCase
{
    use RefreshDatabase;

    private function fakeHtmlResponse(): void
    {
        $html = <<<'HTML'
<html>
  <head>
    <script>document.cookie = "a=b";</script>
    <script src="https://www.googletagmanager.com/gtm.js"></script>
  </head>
  <body>
    <form><input type="email" name="email" /></form>
  </body>
</html>
HTML;

        Http::fake([
            '*' => Http::response($html, 200, ['Content-Type' => 'text/html']),
        ]);
    }

    public function test_scan_start_requires_valid_url(): void
    {
        $user = User::factory()->create();
        $site = Site::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $response = $this->postJson('/api/scans/start', [
            'site_id' => $site->id,
            'url' => 'not-a-url',
        ]);

        $response->assertStatus(422);
    }

    public function test_user_cannot_view_other_users_scan(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $siteB = Site::factory()->create(['user_id' => $userB->id]);
        $scanB = Scan::factory()->create(['site_id' => $siteB->id]);

        Sanctum::actingAs($userA);

        $response = $this->getJson("/api/scans/{$scanB->id}");

        $response->assertStatus(403);
    }

    public function test_happy_path_scan_flow(): void
    {
        $this->fakeHtmlResponse();

        $user = User::factory()->create();
        $site = Site::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $start = $this->postJson('/api/scans/start', [
            'site_id' => $site->id,
            'url' => 'http://93.184.216.34',
        ]);

        $start->assertStatus(200);
        $scanId = $start->json('data.id');

        $this->assertDatabaseHas('scans', ['id' => $scanId]);
        $this->assertDatabaseCount('findings', 3);

        $scanResponse = $this->getJson("/api/scans/{$scanId}");
        $scanResponse->assertStatus(200);

        $findingsResponse = $this->getJson("/api/scans/{$scanId}/findings");
        $findingsResponse->assertStatus(200);
    }

    public function test_user_only_lists_own_scans(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $siteA = Site::factory()->create(['user_id' => $userA->id]);
        $siteB = Site::factory()->create(['user_id' => $userB->id]);

        Scan::factory()->create(['site_id' => $siteA->id]);
        Scan::factory()->create(['site_id' => $siteB->id]);

        Sanctum::actingAs($userA);

        $response = $this->getJson('/api/scans');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }
}
