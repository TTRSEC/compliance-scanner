<?php

namespace App\Services\Crawler\Detectors;

/**
 * AnalyticsDetector checks for common analytics scripts.
 */
class AnalyticsDetector
{
    public function detect(string $html): array
    {
        $findings = [];

        $patterns = [
            'google-analytics.com/analytics.js',
            'googletagmanager.com/gtm.js',
            'gtag/js',
            'gtag(\'config\'',
        ];

        $matched = false;
        foreach ($patterns as $pattern) {
            if (stripos($html, $pattern) !== false) {
                $matched = true;
                break;
            }
        }

        if ($matched) {
            $findings[] = [
                'type' => 'analytics',
                'title' => 'Analytics script tespit edildi',
                'description' => 'GA/GTM gibi analitik scriptlerine işaret eden içerik bulundu.',
                'severity' => 'medium',
                'evidence' => 'analytics script pattern',
                'meta' => [
                    'patterns' => $patterns,
                ],
            ];
        }

        return $findings;
    }
}
