@extends('admin.layouts.app')
@section('title', $page->exists ? 'Edit page' : 'New page')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.pages.index') }}">← All pages</a>
<h1 class="mt-2 font-serif text-5xl tracking-tight">{{ $page->exists ? 'Edit page' : 'New page' }}</h1>
<form method="POST" action="{{ $page->exists ? route('admin.pages.update', $page) : route('admin.pages.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
    @csrf @if($page->exists) @method('PUT') @endif
    <section class="admin-card p-6">
        <div class="grid gap-5 lg:grid-cols-2">
            <div><label class="field-label" for="title">Title</label><input class="field-input" id="title" name="title" value="{{ old('title', $page->title) }}" required></div>
            <div><label class="field-label" for="slug">Slug</label><input class="field-input" id="slug" name="slug" value="{{ old('slug', $page->slug) }}" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" placeholder="auto-generated"><p class="field-help">The About page uses <code>about</code>.</p></div>
            <div class="lg:col-span-2"><label class="field-label" for="excerpt">Excerpt / introduction</label><textarea class="field-input" id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $page->excerpt) }}</textarea></div>
            <div><label class="field-label" for="status">Status</label><select class="field-input" id="status" name="status"><option value="published" @selected(old('status', $page->status) === 'published')>Published</option><option value="draft" @selected(old('status', $page->status) === 'draft')>Draft</option></select></div>
            <div><label class="field-label" for="hero_media_id">Hero image</label><select class="field-input" id="hero_media_id" name="hero_media_id"><option value="">No image</option>@foreach($images ?? [] as $image)<option value="{{ $image->id }}" @selected((string) old('hero_media_id', $page->hero_media_id) === (string) $image->id)>{{ $image->title ?: $image->original_name }} (#{{ $image->id }})</option>@endforeach</select><label class="field-label mt-3" for="hero_upload">Or upload a new image</label><input class="field-input" type="file" id="hero_upload" name="hero_upload" accept="image/jpeg,image/png,image/webp,image/avif"></div>
            <div class="lg:col-span-2"><label class="field-label" for="body_html">Page content</label><textarea class="field-input" id="body_html" name="body_html" data-rich-editor rows="14">{{ old('body_html', $page->body_html) }}</textarea></div>
            <div><label class="field-label" for="meta_title">SEO title <span class="font-normal normal-case tracking-normal">(optional)</span></label><input class="field-input" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"></div>
            <div><label class="field-label" for="meta_description">SEO description <span class="font-normal normal-case tracking-normal">(optional)</span></label><input class="field-input" id="meta_description" name="meta_description" value="{{ old('meta_description', $page->meta_description) }}"></div>
        </div>
        <div class="mt-6 flex gap-3 border-t border-stone-100 pt-5"><button class="btn-admin btn-admin--primary" type="submit">Save page</button><a class="btn-admin btn-admin--secondary" href="{{ route('admin.pages.index') }}">Cancel</a></div>
    </section>
</form>
@if($page->exists && $page->slug !== 'about')
<form method="POST" action="{{ route('admin.pages.destroy', $page) }}" class="mt-6" data-confirm="Delete “{{ $page->title }}”?">@csrf @method('DELETE')<button class="btn-admin btn-admin--danger" type="submit">Delete page</button></form>
@endif
@endsection
