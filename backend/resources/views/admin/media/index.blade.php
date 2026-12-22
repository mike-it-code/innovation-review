@extends('admin.layouts.app')
@section('title', 'Media library')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Assets</p><h1 class="mt-1 font-serif text-5xl tracking-tight">Media library</h1><p class="mt-2 text-sm text-stone-500">Upload images and PDFs once, then select them in articles, pages, events and magazines.</p></div>
</div>
<details class="admin-card mt-6 p-5" open>
    <summary class="cursor-pointer font-serif text-2xl">Upload files</summary>
    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-5 grid gap-4 lg:grid-cols-[1fr_1fr_auto] lg:items-end">
        @csrf
        <div><label class="field-label" for="files">Choose images or PDFs</label><input class="field-input" type="file" id="files" name="files[]" multiple accept="image/jpeg,image/png,image/webp,image/avif,application/pdf" required><p class="field-help">Up to 12 files at once. Images: JPG, PNG, WebP, AVIF. Documents: PDF. Max 20 MB each.</p></div>
        <div><label class="field-label" for="alt_text">Alt text for the batch <span class="font-normal normal-case tracking-normal">(optional)</span></label><input class="field-input" id="alt_text" name="alt_text" placeholder="Describe the image for screen readers"></div>
        <button class="btn-admin btn-admin--primary" type="submit">Upload files</button>
    </form>
</details>
<form method="GET" class="mt-5 flex flex-wrap items-end gap-3">
    <div class="min-w-[220px] flex-1"><label class="field-label" for="q">Search media</label><input class="field-input" id="q" name="q" value="{{ request('q') }}" placeholder="File name, title or alt text"></div>
    <div><label class="field-label" for="kind">Type</label><select class="field-input" id="kind" name="kind"><option value="">All types</option><option value="image" @selected(request('kind') === 'image')>Images</option><option value="document" @selected(request('kind') === 'document')>PDF documents</option></select></div>
    <button class="btn-admin btn-admin--secondary" type="submit">Filter</button>
</form>
<div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
    @forelse ($media as $medium)
        <article class="admin-card overflow-hidden">
            @if ($medium->kind === 'image')
                <a href="{{ url($medium->url) }}" target="_blank" rel="noopener" class="block aspect-[4/3] overflow-hidden bg-stone-100"><img src="{{ url($medium->url) }}" alt="{{ $medium->alt_text }}" class="h-full w-full object-cover" loading="lazy"></a>
            @else
                <a href="{{ url($medium->url) }}" target="_blank" rel="noopener" class="flex aspect-[4/3] flex-col items-center justify-center bg-forest-900 text-white"><span class="font-serif text-5xl">PDF</span><span class="mt-2 px-4 text-center text-xs text-emerald-100/75">{{ Str::limit($medium->original_name, 40) }}</span></a>
            @endif
            <div class="p-4">
                <p class="truncate text-sm font-medium" title="{{ $medium->original_name }}">{{ $medium->title ?: $medium->original_name }}</p>
                <p class="mt-1 text-xs text-stone-400">{{ $medium->kind === 'image' && $medium->width ? $medium->width.' × '.$medium->height.' px · ' : '' }}{{ number_format($medium->size / 1024, 0) }} KB · #{{ $medium->id }}</p>
                @if ($medium->alt_text)<p class="mt-2 line-clamp-2 text-xs leading-5 text-stone-500">Alt: {{ $medium->alt_text }}</p>@endif
                <div class="mt-4 flex flex-wrap items-center gap-3 text-xs font-semibold">
                    <a class="text-forest-800 hover:underline" href="{{ route('admin.media.edit', $medium) }}">Edit</a>
                    <a class="text-stone-500 hover:underline" target="_blank" rel="noopener" href="{{ url($medium->url) }}">Open ↗</a>
                    <form class="ml-auto" method="POST" action="{{ route('admin.media.destroy', $medium) }}" data-confirm="Delete this media file? This cannot be undone.">@csrf @method('DELETE')<button class="text-red-700 hover:underline" type="submit">Delete</button></form>
                </div>
            </div>
        </article>
    @empty
        <p class="col-span-full rounded-2xl border border-dashed border-stone-300 p-10 text-center text-sm text-stone-500">No media files found.</p>
    @endforelse
</div>
@if($media->hasPages())<div class="mt-6">{{ $media->links() }}</div>@endif
@endsection
