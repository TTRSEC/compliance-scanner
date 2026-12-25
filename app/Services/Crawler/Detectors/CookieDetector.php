<?php

namespace App\Services\Crawler\Detectors;

/**
 * CookieDetector checks for cookie usage or cookie banners in HTML.
 */
class CookieDetector
{
    public function detect(string $html): array
    {
        $findings = [];

        $hasCookieScript = stripos($html, 'document.cookie') !== false;
        $hasCookieBanner = preg_match('/cookie\\s*(consent|banner|policy|notice)/i', $html) === 1;

        if ($hasCookieScript || $hasCookieBanner) {
            $findings[] = [
                'type' => 'cookie',
                'title' => 'Cookie kullanımı tespit edildi',
                'description' => 'Sayfada cookie kullanımı veya cookie banner izleri bulundu.',
                'severity' => 'medium',
                'evidence' => $hasCookieScript ? 'document.cookie' : 'cookie banner keyword',
                'meta' => [
                    'cookie_script' => $hasCookieScript,
                    'cookie_banner' => $hasCookieBanner,
                ],
            ];
        }

        return $findings;
    }
}
