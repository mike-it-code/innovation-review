<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Event;
use App\Models\Magazine;
use App\Models\Media;
use App\Models\Page;
use App\Services\MediaUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MediaLibraryController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::query()->latest('id');
        if ($request->filled('kind')) {
            $query->where('kind', $request->string('kind'));
        }
        if ($request->filled('q')) {
            $query->where(fn ($q) => $q->where('original_name', 'like', '%'.$request->string('q').'%')
                ->orWhere('alt_text', 'like', '%'.$request->string('q').'%')
                ->orWhere('title', 'like', '%'.$request->string('q').'%'));
        }

        return view('admin.media.index', ['media' => $query->paginate(24)->withQueryString()]);
    }

    public function store(Request $request, MediaUploader $uploader)
    {
        $request->validate([
            'files' => ['required', 'array', 'min:1', 'max:12'],
            'files.*' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,avif,pdf', 'max:20480'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);
        $count = 0;
        foreach ($request->file('files') as $file) {
            $mime = $file->getMimeType();
            if ($mime === 'application/pdf') {
                $uploader->document($file, $request->input('alt_text') ?: null);
            } else {
                $uploader->image($file, $request->input('alt_text') ?: null);
            }
            $count++;
        }

        return back()->with('status', "Uploaded {$count} file".($count === 1 ? '' : 's').'.');
    }

    public function inlineUpload(Request $request, MediaUploader $uploader)
    {
        $request->validate(['file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192']]);
        $media = $uploader->image($request->file('file'));

        return response()->json([
            'id' => $media->id, 'url' => url($media->url), 'alt' => $media->alt_text ?? '', 'kind' => $media->kind,
        ], 201);
    }

    public function edit(Media $medium)
    {
        return view('admin.media.edit', ['medium' => $medium]);
    }

    public function update(Request $request, Media $medium)
    {
        $data = $request->validate([
            'alt_text' => ['nullable', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
        ]);
        $medium->update($data);

        return redirect()->route('admin.media.index')->with('status', 'Media details saved.');
    }

    public function destroy(Media $medium, MediaUploader $uploader)
    {
        $used = Article::where('hero_media_id', $medium->id)->orWhere('pdf_media_id', $medium->id)->exists()
            || Page::where('hero_media_id', $medium->id)->exists()
            || Event::where('hero_media_id', $medium->id)->exists()
            || Magazine::where('cover_media_id', $medium->id)->orWhere('pdf_media_id', $medium->id)->exists();
        if ($used) {
            return back()->withErrors(['media' => 'This file is in use on the site. Replace it in the relevant article or page first.']);
        }
        Storage::disk($medium->disk)->delete($medium->path);
        $medium->delete();

        return back()->with('status', 'Media deleted.');
    }
}
