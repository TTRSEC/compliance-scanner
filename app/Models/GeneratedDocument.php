<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * GeneratedDocument model stores generated policy documents.
 */
class GeneratedDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'site_id',
        'type',
        'title',
        'content_markdown',
        'generated_at',
    ];

    protected $casts = [
        'generated_at' => 'datetime',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }
}
