<?php

namespace App\Services\Risk;

use Illuminate\Support\Collection;

/**
 * RiskScorer calculates a risk score (0-100) based on findings.
 */
class RiskScorer
{
    public function score(array|Collection $findings): int
    {
        $items = $findings instanceof Collection ? $findings->all() : $findings;

        $total = 0;
        foreach ($items as $finding) {
            $type = is_array($finding) ? ($finding['type'] ?? 'unknown') : ($finding->type ?? 'unknown');
            $severity = is_array($finding) ? ($finding['severity'] ?? 'low') : ($finding->severity ?? 'low');

            // Base weights by finding type keep scoring predictable and easy to tune.
            $total += $this->typeWeight($type);
            $total += $this->severityWeight($severity);
        }

        return min(100, max(0, $total));
    }

    private function typeWeight(string $type): int
    {
        return match (strtolower($type)) {
            'cookie' => 15,
            'analytics' => 20,
            'form' => 25,
            default => 5,
        };
    }

    private function severityWeight(string $severity): int
    {
        return match (strtolower($severity)) {
            'high' => 40,
            'medium' => 25,
            'low' => 10,
            default => 5,
        };
    }
}
