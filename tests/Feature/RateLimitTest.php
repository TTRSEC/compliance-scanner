<?php

namespace Tests\Feature;

use App\Models\Site;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_token_rate_limit(): void
    {
        $user = User::factory()->create(['password' => 'secret123']);

        $lastResponse = null;
        for ($i = 0; $i < 11; $i++) {
            $lastResponse = $this->postJson('/api/auth/token', [
                'email' => $user->email,
                'password' => 'secret123',
            ]);
        }

        $lastResponse->assertStatus(429);
    }

    public function test_scan_start_rate_limit(): void
    {
        Http::fake([
            '*' => Http::response('<html></html>', 200, ['Content-Type' => 'text/html']),
        ]);

        $user = User::factory()->create();
        $site = Site::factory()->create(['user_id' => $user->id]);
        Sanctum::actingAs($user);

        $lastResponse = null;
        for ($i = 0; $i < 31; $i++) {
            $lastResponse = $this->postJson('/api/scans/start', [
                'site_id' => $site->id,
                'url' => 'http://93.184.216.34',
            ]);
        }

        $lastResponse->assertStatus(429);
    }
}
