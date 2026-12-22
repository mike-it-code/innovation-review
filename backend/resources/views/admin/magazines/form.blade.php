@extends('admin.layouts.app')
@section('title', $magazine->exists ? 'Edit magazine' : 'New magazine')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.magazines.index') }}">← All magazines</a>
<h1 class="mt-2 font-serif text-5xl tracking-tight">{{ $magazine->exists ? 'Edit magazine' : 'New magazine issue' }}</h1>
<form method="POST" action="{{ $magazine->exists ? route('admin.magazines.update', $magazine) : route('admin.magazines.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
    @csrf @if($magazine->exists) @method('PUT') @endif
    <section class="admin-card p-6">
        <div class="grid gap-5 lg:grid-cols-2">
            <div class="lg:col-span-2"><label class="field-label" for="title">Issue title</label><input class="field-input" id="title" name="title" value="{{ old('title', $magazine->title) }}" required></div>
            <div><label class="field-label" for="slug">Slug</label><input class="field-input" id="slug" name="slug" value="{{ old('slug', $magazine->slug) }}" placeholder="issue-001" pattern="[a-z0-9]+(?:-[a-z0-9]+)*"></div>
            <div><label class="field-label" for="published_at">Publication date</label><input class="field-input" type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $magazine->published_at?->format('Y-m-d\TH:i')) }}"></div>
            <div><label class="field-label" for="volume">Volume</label><input class="field-input" id="volume" name="volume" value="{{ old('volume', $magazine->volume) }}" placeholder="Volume 1"></div>
            <div><label class="field-label" for="issue_number">Issue number</label><input class="field-input" id="issue_number" name="issue_number" value="{{ old('issue_number', $magazine->issue_number) }}" placeholder="Issue 001"></div>
            <div><label class="field-label" for="publication_year">Year</label><input class="field-input" type="number" min="1900" max="2200" id="publication_year" name="publication_year" value="{{ old('publication_year', $magazine->publication_year) }}"></div>
            <div class="flex items-end"><label class="flex items-center gap-2 pb-2 text-sm"><input type="checkbox" name="is_current" value="1" class="h-4 w-4" @checked(old('is_current', $magazine->is_current))> Current issue (shown on the homepage)</label></div>
            <div class="lg:col-span-2"><label class="field-label" for="summary">Summary</label><textarea class="field-input" id="summary" name="summary" rows="3">{{ old('summary', $magazine->summary) }}</textarea></div>
            <div class="lg:col-span-2"><label class="field-label" for="cover_lines_text">Cover lines <span class="font-normal normal-case tracking-normal">(one per line)</span></label><textarea class="field-input" id="cover_lines_text" name="cover_lines_text" rows="5" placeholder="Why timing is everything in innovation&#10;The role of discipline in innovation">{{ old('cover_lines_text', $magazine->cover_lines ? implode("\n", array_column($magazine->cover_lines, 'title')) : '') }}</textarea><p class="field-help">These appear as “In this issue” links on the homepage.</p></div>
        </div>
    </section>
    <section class="admin-card p-6">
        <h2 class="font-serif text-2xl">Cover &amp; PDF</h2>
        <div class="mt-5 grid gap-6 lg:grid-cols-2">
            <div>@if($magazine->coverMedia)<img class="mb-3 h-48 rounded-xl object-contain" src="{{ url($magazine->coverMedia->url) }}" alt="">@endif<label class="field-label" for="cover_media_id">Existing cover</label><select class="field-input" id="cover_media_id" name="cover_media_id"><option value="">No cover</option>@foreach($covers ?? [] as $cover)<option value="{{ $cover->id }}" @selected((string) old('cover_media_id', $magazine->cover_media_id) === (string) $cover->id)>{{ $cover->title ?: $cover->original_name }} (#{{ $cover->id }})</option>@endforeach</select><label class="field-label mt-3" for="cover_upload">Or upload a new cover image</label><input class="field-input" type="file" id="cover_upload" name="cover_upload" accept="image/jpeg,image/png,image/webp,image/avif"></div>
            <div><label class="field-label" for="pdf_media_id">Existing PDF</label><select class="field-input" id="pdf_media_id" name="pdf_media_id"><option value="">No PDF</option>@foreach($documents ?? [] as $document)<option value="{{ $document->id }}" @selected((string) old('pdf_media_id', $magazine->pdf_media_id) === (string) $document->id)>{{ $document->original_name }} (#{{ $document->id }})</option>@endforeach</select><label class="field-label mt-3" for="pdf_upload">Or upload a new PDF</label><input class="field-input" type="file" id="pdf_upload" name="pdf_upload" accept="application/pdf"><p class="field-help">Upload the full issue PDF. Max 30 MB.</p></div>
        </div>
        <div class="mt-6 flex gap-3 border-t border-stone-100 pt-5"><button class="btn-admin btn-admin--primary" type="submit">Save issue</button><a class="btn-admin btn-admin--secondary" href="{{ route('admin.magazines.index') }}">Cancel</a></div>
    </section>
</form>
@if($magazine->exists)<form method="POST" action="{{ route('admin.magazines.destroy', $magazine) }}" class="mt-6" data-confirm="Delete “{{ $magazine->title }}”?">@csrf @method('DELETE')<button class="btn-admin btn-admin--danger" type="submit">Delete issue</button></form>@endif
@endsection
