<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'category_id', 'hero_media_id', 'pdf_media_id', 'title', 'slug', 'dek', 'body_html',
        'author_name', 'read_time_minutes', 'display_type', 'layout', 'status', 'published_at',
        'is_main', 'is_briefing', 'briefing_position', 'show_in_stories', 'story_position',
        'is_editor_pick', 'editor_position', 'is_archive_pick', 'show_in_reports',
        'report_position', 'show_in_resources', 'resource_featured', 'resource_position',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_main' => 'boolean', 'is_briefing' => 'boolean', 'show_in_stories' => 'boolean',
            'is_editor_pick' => 'boolean', 'is_archive_pick' => 'boolean',
            'show_in_reports' => 'boolean', 'show_in_resources' => 'boolean',
            'resource_featured' => 'boolean', 'read_time_minutes' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function heroMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'hero_media_id');
    }

    public function pdfMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'pdf_media_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function isPdf(): bool
    {
        return $this->pdf_media_id !== null;
    }
}
