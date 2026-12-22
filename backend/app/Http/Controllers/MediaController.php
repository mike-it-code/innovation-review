<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function show(Media $media, ?string $filename = null)
    {
        $disk = Storage::disk($media->disk);
        abort_unless($disk->exists($media->path), 404);

        return response()->file($disk->path($media->path), [
            'Content-Type' => $media->mime_type,
            'Cache-Control' => 'public, max-age=2592000',
            'Content-Disposition' => 'inline; filename="'.addslashes($media->original_name).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
