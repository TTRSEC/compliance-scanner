<?php

namespace Tests\Unit;

use App\Services\Security\UrlSafetyChecker;
use Tests\TestCase;

class UrlSafetyCheckerTest extends TestCase
{
    public function test_blocked_urls_are_rejected(): void
    {
        $checker = new UrlSafetyChecker();

        $blocked = [
            'http://127.0.0.1',
            'http://localhost',
            'http://0.0.0.0',
            'http://169.254.169.254/latest/meta-data',
            'http://192.168.1.10',
            'http://10.0.0.5',
            'http://127.0.0.2',
            'http://100.64.0.1',
            'http://224.0.0.1',
            'http://[::1]',
            'http://[fe90::1]',
            'http://[fd00::1]',
            'http://[::ffff:10.0.0.5]',
            'http://[64:ff9b::a00:5]',
            'http://[2002:a00:5::1]',
            'ftp://93.184.216.34',
        ];

        foreach ($blocked as $url) {
            [$ok] = $checker->validate($url);
            $this->assertFalse($ok, "URL should be blocked: {$url}");
        }
    }

    public function test_public_ip_url_is_allowed(): void
    {
        $checker = new UrlSafetyChecker();

        [$ok, $message] = $checker->validate('http://93.184.216.34');

        $this->assertTrue($ok, $message ?? 'Public URL should be allowed.');
    }
}
