<?php

namespace Tests\Unit;

use App\Services\Crawler\SimpleCrawler;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class SimpleCrawlerTest extends TestCase
{
    public function test_redirect_to_private_ip_is_never_requested(): void
    {
        Http::fake([
            'http://93.184.216.34*' => Http::response('', 302, ['Location' => 'http://169.254.169.254/latest']),
            '*' => Http::response('secret'),
        ]);

        try {
            (new SimpleCrawler())->fetchHtml('http://93.184.216.34');
            $this->fail('The redirect should be rejected.');
        } catch (RuntimeException) {
            Http::assertSentCount(1);
        }
    }

    public function test_relative_redirect_is_followed(): void
    {
        Http::fake([
            'http://93.184.216.34/home' => Http::response('<html>ok</html>'),
            '*' => Http::response('', 301, ['Location' => '/home']),
        ]);

        $this->assertSame('<html>ok</html>', (new SimpleCrawler())->fetchHtml('http://93.184.216.34'));
    }

    public function test_redirect_loop_stops(): void
    {
        Http::fake(['*' => Http::response('', 302, ['Location' => '/again'])]);

        $this->expectException(RuntimeException::class);
        try {
            (new SimpleCrawler())->fetchHtml('http://93.184.216.34');
        } finally {
            Http::assertSentCount(4);
        }
    }

    public function test_oversized_body_is_rejected(): void
    {
        Http::fake(['*' => Http::response(str_repeat('a', 5_000_001))]);

        $this->expectException(RuntimeException::class);
        (new SimpleCrawler())->fetchHtml('http://93.184.216.34');
    }
}
