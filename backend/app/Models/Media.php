<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'disk', 'path', 'original_name', 'mime_type', 'kind', 'size',
        'width', 'height', 'alt_text', 'title',
    ];

    protected function casts(): array
    {
        return ['size' => 'integer', 'width' => 'integer', 'height' => 'integer'];
    }

    public function getUrlAttribute(): string
    {
        return $this->exists ? '/media/'.$this->id.'/'.rawurlencode($this->original_name) : '';
    }

    public function isImage(): bool
    {
        return $this->kind === 'image';
    }
}
