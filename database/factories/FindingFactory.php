<?php

namespace Database\Factories;

use App\Models\Finding;
use App\Models\Scan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Finding>
 */
class FindingFactory extends Factory
{
    protected $model = Finding::class;

    public function definition(): array
    {
        return [
            'scan_id' => Scan::factory(),
            'type' => 'cookie',
            'title' => 'Cookie kullanımı tespit edildi',
            'description' => 'Test finding',
            'severity' => 'medium',
            'evidence' => 'document.cookie',
            'meta' => ['test' => true],
        ];
    }
}
