<?php

namespace App\Services\Crawler;

use App\Services\Security\UrlSafetyChecker;
use GuzzleHttp\Psr7\Uri;
use GuzzleHttp\Psr7\UriResolver;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * SimpleCrawler fetches the HTML content of a single URL.
 */
class SimpleCrawler
{
    private const MAX_BYTES = 5_000_000;

    private const MAX_REDIRECTS = 3;

    public function __construct(private readonly UrlSafetyChecker $checker = new UrlSafetyChecker())
    {
    }

    public function fetchHtml(string $url): string
    {
        $current = $this->normalizeUrl($url);

        // Redirects are followed by hand so each target is checked before it is contacted.
        for ($hop = 0; $hop <= self::MAX_REDIRECTS; $hop++) {
            $response = $this->request($current);

            if ($response->redirect() && $response->header('Location') !== '') {
                $current = (string) UriResolver::resolve(new Uri($current), new Uri($response->header('Location')));

                continue;
            }

            if (! $response->successful()) {
                throw new RuntimeException("Failed to fetch URL: {$current}");
            }

            $body = $response->body();
            if (strlen($body) > self::MAX_BYTES) {
                throw new RuntimeException('Yanıt boyutu sınırı aşıldı.');
            }

            return $body;
        }

        throw new RuntimeException('Yönlendirme sınırı aşıldı.');
    }

    private function request(string $url): Response
    {
        [$ok, $message, $ips] = $this->checker->inspect($url);
        if (! $ok) {
            throw new RuntimeException($message ?? 'URL güvenlik kontrolünden geçemedi.');
        }

        $uri = new Uri($url);
        $port = $uri->getPort() ?? ($uri->getScheme() === 'https' ? 443 : 80);
        $curl = [
            // Aborts the transfer when the limit is passed, before the body fills memory.
            CURLOPT_NOPROGRESS => false,
            CURLOPT_XFERINFOFUNCTION => fn ($handle, $total, $received): int => $received > self::MAX_BYTES ? 1 : 0,
        ];
        $host = trim($uri->getHost(), '[]');
        if (! filter_var($host, FILTER_VALIDATE_IP)) {
            // Connects to the checked IPs, so a changed DNS answer has no effect.
            $curl[CURLOPT_RESOLVE] = ["{$host}:{$port}:".implode(',', $ips)];
        }

        return Http::timeout(10)
            ->withOptions([
                'connect_timeout' => 3,
                'allow_redirects' => false,
                'decode_content' => false,
                'proxy' => '',
                'curl' => $curl,
            ])
            ->accept('text/html')
            ->get($url);
    }

    private function normalizeUrl(string $url): string
    {
        return Str::startsWith($url, ['http://', 'https://']) ? $url : 'https://'.$url;
    }
}
