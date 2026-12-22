<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Magazine extends Model
{
    protected $fillable = [
        'cover_media_id', 'pdf_media_id', 'title', 'slug', 'volume', 'issue_number',
        'publication_year', 'summary', 'cover_lines', 'is_current', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'cover_lines' => 'array', 'is_current' => 'boolean',
            'published_at' => 'datetime', 'publication_year' => 'integer',
        ];
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function pdfMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'pdf_media_id');
    }
}
