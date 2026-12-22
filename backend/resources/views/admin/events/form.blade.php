@extends('admin.layouts.app')
@section('title', $event->exists ? 'Edit event' : 'New event')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.events.index') }}">← All events</a>
<h1 class="mt-2 font-serif text-5xl tracking-tight">{{ $event->exists ? 'Edit event' : 'New event' }}</h1>
<form method="POST" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
    @csrf @if($event->exists) @method('PUT') @endif
    <section class="admin-card p-6">
        <h2 class="font-serif text-2xl">Event details</h2>
        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            <div class="lg:col-span-2"><label class="field-label" for="title">Title</label><input class="field-input" id="title" name="title" value="{{ old('title', $event->title) }}" required></div>
            <div><label class="field-label" for="slug">Slug</label><input class="field-input" id="slug" name="slug" value="{{ old('slug', $event->slug) }}" placeholder="auto-generated" pattern="[a-z0-9]+(?:-[a-z0-9]+)*"></div>
            <div><label class="field-label" for="format">Format / label</label><input class="field-input" id="format" name="format" value="{{ old('format', $event->format) }}" placeholder="e.g. Flagship forum, Roundtable"><p class="field-help">Shown as the event label above the title.</p></div>
            <div><label class="field-label" for="starts_at">Starts</label><input class="field-input" type="datetime-local" id="starts_at" name="starts_at" value="{{ old('starts_at', $event->starts_at?->format('Y-m-d\TH:i')) }}" required></div>
            <div><label class="field-label" for="ends_at">Ends <span class="font-normal normal-case tracking-normal">(optional)</span></label><input class="field-input" type="datetime-local" id="ends_at" name="ends_at" value="{{ old('ends_at', $event->ends_at?->format('Y-m-d\TH:i')) }}"></div>
            <div><label class="field-label" for="venue">Venue</label><input class="field-input" id="venue" name="venue" value="{{ old('venue', $event->venue) }}"></div>
            <div><label class="field-label" for="city">City / location</label><input class="field-input" id="city" name="city" value="{{ old('city', $event->city) }}" placeholder="Nairobi, Kenya"></div>
            <div class="lg:col-span-2"><label class="field-label" for="summary">Short summary</label><textarea class="field-input" id="summary" name="summary" rows="3">{{ old('summary', $event->summary) }}</textarea></div>
            <div class="lg:col-span-2"><label class="field-label" for="body_html">Full description</label><textarea id="body_html" name="body_html" data-rich-editor rows="10">{{ old('body_html', $event->body_html) }}</textarea></div>
            <div><label class="field-label" for="registration_url">Registration link <span class="font-normal normal-case tracking-normal">(optional)</span></label><input class="field-input" type="url" id="registration_url" name="registration_url" value="{{ old('registration_url', $event->registration_url) }}" placeholder="https://…"></div>
            <div><label class="field-label" for="status">Status</label><select class="field-input" id="status" name="status"><option value="draft" @selected(old('status', $event->status) === 'draft')>Draft</option><option value="published" @selected(old('status', $event->status) === 'published')>Published</option></select></div>
            <div><label class="field-label" for="hero_media_id">Feature image</label><select class="field-input" id="hero_media_id" name="hero_media_id"><option value="">No image</option>@foreach($images ?? [] as $image)<option value="{{ $image->id }}" @selected((string) old('hero_media_id', $event->hero_media_id) === (string) $image->id)>{{ $image->title ?: $image->original_name }} (#{{ $image->id }})</option>@endforeach</select><label class="field-label mt-3" for="hero_upload">Or upload a new image</label><input class="field-input" type="file" id="hero_upload" name="hero_upload" accept="image/jpeg,image/png,image/webp,image/avif"></div>
            <div class="flex items-end"><label class="flex items-center gap-2 pb-2 text-sm"><input type="checkbox" name="is_featured" value="1" class="h-4 w-4" @checked(old('is_featured', $event->is_featured))> Feature in the homepage events block</label></div>
        </div>
        <div class="mt-6 flex gap-3 border-t border-stone-100 pt-5"><button class="btn-admin btn-admin--primary" type="submit">Save event</button><a class="btn-admin btn-admin--secondary" href="{{ route('admin.events.index') }}">Cancel</a></div>
    </section>
</form>
@if($event->exists)<form method="POST" action="{{ route('admin.events.destroy', $event) }}" class="mt-6" data-confirm="Delete “{{ $event->title }}”?">@csrf @method('DELETE')<button class="btn-admin btn-admin--danger" type="submit">Delete event</button></form>@endif
@endsection
