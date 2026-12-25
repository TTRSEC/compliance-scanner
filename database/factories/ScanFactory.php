<?php

namespace Database\Factories;

use App\Models\Scan;
use App\Models\Site;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Scan>
 */
class ScanFactory extends Factory
{
    protected $model = Scan::class;

    public function definition(): array
    {
        return [
            'site_id' => Site::factory(),
            'status' => 'completed',
            'risk_score' => 30,
            'target_url' => $this->faker->url(),
            'started_at' => now()->subMinute(),
            'finished_at' => now(),
        ];
    }
}
