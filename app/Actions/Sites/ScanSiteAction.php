<?php

namespace App\Actions\Sites;

use App\Models\Scan;
use App\Models\Site;
use App\Services\Crawler\Detectors\AnalyticsDetector;
use App\Services\Crawler\Detectors\CookieDetector;
use App\Services\Crawler\Detectors\FormDetector;
use App\Services\Crawler\SimpleCrawler;
use App\Services\Risk\RiskScorer;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * ScanSiteAction runs a single-page scan and persists findings.
 */
class ScanSiteAction
{
    public function __construct(
        private readonly SimpleCrawler $crawler,
        private readonly CookieDetector $cookieDetector,
        private readonly AnalyticsDetector $analyticsDetector,
        private readonly FormDetector $formDetector,
        private readonly RiskScorer $riskScorer
    ) {
    }

    public function execute(Site $site, string $url): Scan
    {
        $scan = Scan::create([
            'site_id' => $site->id,
            'status' => 'running',
            'risk_score' => null,
            'started_at' => now(),
            'target_url' => $url,
        ]);

        try {
            $html = $this->crawler->fetchHtml($url);

            $findingPayloads = [
                ...$this->cookieDetector->detect($html),
                ...$this->analyticsDetector->detect($html),
                ...$this->formDetector->detect($html),
            ];

            DB::transaction(function () use ($scan, $findingPayloads, $site) {
                foreach ($findingPayloads as $payload) {
                    $scan->findings()->create($payload);
                }

                $riskScore = $this->riskScorer->score($findingPayloads);

                $scan->update([
                    'status' => 'completed',
                    'risk_score' => $riskScore,
                    'finished_at' => now(),
                ]);

                $site->update(['last_scanned_at' => now()]);
            });
        } catch (Throwable $e) {
            $scan->update([
                'status' => 'failed',
                'finished_at' => now(),
            ]);

            throw $e;
        }

        return $scan->fresh(['findings', 'site']);
    }
}
