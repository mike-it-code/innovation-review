@extends('admin.layouts.app')
@section('title', 'Magazines')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Print &amp; digital editions</p><h1 class="mt-1 font-serif text-5xl tracking-tight">Magazines</h1><p class="mt-2 text-sm text-stone-500">Upload an issue cover and PDF; the current issue appears on the homepage.</p></div>
    <a class="btn-admin btn-admin--primary" href="{{ route('admin.magazines.create') }}">+ New issue</a>
</div>
<div class="admin-card mt-6 overflow-hidden"><div class="overflow-x-auto"><table class="admin-table">
    <thead><tr><th>Issue</th><th>Issue details</th><th>Year</th><th>Current</th><th></th></tr></thead>
    <tbody>@forelse($magazines as $magazine)
        <tr><td><div class="flex items-center gap-3">@if($magazine->coverMedia)<img class="h-16 w-12 rounded object-cover" src="{{ url($magazine->coverMedia->url) }}" alt="">@endif<a class="font-medium hover:text-forest-700" href="{{ route('admin.magazines.edit', $magazine) }}">{{ $magazine->title }}</a></div></td><td class="text-xs text-stone-500">{{ $magazine->volume }} · {{ $magazine->issue_number }}</td><td class="text-xs text-stone-500">{{ $magazine->publication_year }}</td><td><span class="badge {{ $magazine->is_current ? 'badge--green' : 'badge--stone' }}">{{ $magazine->is_current ? 'Current' : 'Archive' }}</span></td><td><a class="text-xs font-semibold text-forest-800 hover:underline" href="{{ route('admin.magazines.edit', $magazine) }}">Edit</a></td></tr>
    @empty<tr><td colspan="5" class="p-8 text-center text-stone-500">No magazines yet.</td></tr>@endforelse</tbody>
</table></div></div>
@endsection
