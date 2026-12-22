<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class MediaUploader
{
    public function image(UploadedFile $file, ?string $alt = null): Media
    {
        $mime = $file->getMimeType();
        $extension = match ($mime) {
            'image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/avif' => 'avif',
            default => throw new \InvalidArgumentException('Unsupported image type.'),
        };
        $path = $file->storeAs('uploads/'.date('Y/m'), Str::uuid().'.'.$extension, 'public');
        $dimensions = @getimagesize($file->getRealPath()) ?: [null, null];

        return Media::create([
            'disk' => 'public', 'path' => $path, 'original_name' => $file->getClientOriginalName(),
            'mime_type' => $mime, 'kind' => 'image', 'size' => $file->getSize(),
            'width' => $dimensions[0] ?? null, 'height' => $dimensions[1] ?? null, 'alt_text' => $alt ?: null,
        ]);
    }

    public function document(UploadedFile $file, ?string $title = null): Media
    {
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        if ($mime !== 'application/pdf') {
            throw new \InvalidArgumentException('Only PDF documents are supported.');
        }
        $path = $file->storeAs('uploads/'.date('Y/m'), Str::uuid().'.pdf', 'public');

        return Media::create([
            'disk' => 'public', 'path' => $path, 'original_name' => $file->getClientOriginalName(),
            'mime_type' => 'application/pdf', 'kind' => 'document', 'size' => $file->getSize(),
            'title' => $title ?: $file->getClientOriginalName(),
        ]);
    }
}
