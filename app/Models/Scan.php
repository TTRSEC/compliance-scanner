<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Scan model stores a single scan execution for a site.
 */
class Scan extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'status',
        'risk_score',
        'started_at',
        'finished_at',
        'target_url',
    ];

    protected $casts = [
        'risk_score' => 'integer',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function findings(): HasMany
    {
        return $this->hasMany(Finding::class);
    }
}
