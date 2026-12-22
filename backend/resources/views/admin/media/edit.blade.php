@extends('admin.layouts.app')
@section('title', 'Edit media')
@section('content')
<a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.media.index') }}">← Media library</a>
<h1 class="mt-2 break-words font-serif text-4xl tracking-tight">{{ $medium->original_name }}</h1>
<div class="mt-6 grid max-w-5xl gap-6 lg:grid-cols-[1fr_1fr]">
    <div class="admin-card overflow-hidden">
        @if($medium->kind === 'image')<img class="h-full max-h-[480px] w-full object-contain bg-stone-100" src="{{ url($medium->url) }}" alt="{{ $medium->alt_text }}">@else<div class="flex aspect-[4/3] flex-col items-center justify-center bg-forest-900 text-white"><span class="font-serif text-6xl">PDF</span><a class="mt-4 underline" href="{{ url($medium->url) }}" target="_blank" rel="noopener">Open document ↗</a></div>@endif
    </div>
    <div>
        <form method="POST" action="{{ route('admin.media.update', $medium) }}" class="admin-card space-y-5 p-6">@csrf @method('PUT')
            <div><label class="field-label" for="title">Title</label><input class="field-input" id="title" name="title" value="{{ old('title', $medium->title) }}"></div>
            <div><label class="field-label" for="alt_text">Alt text</label><textarea class="field-input" id="alt_text" name="alt_text" rows="3">{{ old('alt_text', $medium->alt_text) }}</textarea><p class="field-help">Describe the image for people using screen readers.</p></div>
            <button class="btn-admin btn-admin--primary" type="submit">Save details</button>
        </form>
        <dl class="mt-5 space-y-1 rounded-xl bg-white/60 p-4 text-xs text-stone-500">
            <div class="flex justify-between gap-4"><dt>Type</dt><dd>{{ $medium->mime_type }}</dd></div>
            <div class="flex justify-between gap-4"><dt>Size</dt><dd>{{ number_format($medium->size / 1024, 1) }} KB</dd></div>
            @if($medium->width)<div class="flex justify-between gap-4"><dt>Dimensions</dt><dd>{{ $medium->width }} × {{ $medium->height }} px</dd></div>@endif
            <div class="flex justify-between gap-4"><dt>ID</dt><dd>#{{ $medium->id }}</dd></div>
        </dl>
    </div>
</div>
@endsection
