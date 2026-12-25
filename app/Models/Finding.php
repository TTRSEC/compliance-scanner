<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Finding model stores detected issues for a scan.
 */
class Finding extends Model
{
    use HasFactory;

    protected $fillable = [
        'scan_id',
        'type',
        'title',
        'description',
        'severity',
        'evidence',
        'meta',
    ];

    protected $casts = [
        'meta' => 'array',
    ];

    public function scan(): BelongsTo
    {
        return $this->belongsTo(Scan::class);
    }
}
