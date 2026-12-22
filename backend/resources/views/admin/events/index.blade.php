@extends('admin.layouts.app')
@section('title', 'Events')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">What’s on</p><h1 class="mt-1 font-serif text-5xl tracking-tight">Events</h1><p class="mt-2 text-sm text-stone-500">Manage the homepage events block and event detail pages.</p></div>
    <a class="btn-admin btn-admin--primary" href="{{ route('admin.events.create') }}">+ New event</a>
</div>
<div class="admin-card mt-6 overflow-hidden"><div class="overflow-x-auto"><table class="admin-table">
    <thead><tr><th>Event</th><th>Date</th><th>Format</th><th>Status</th><th></th></tr></thead>
    <tbody>@forelse($events as $event)
        <tr><td><a class="font-medium hover:text-forest-700" href="{{ route('admin.events.edit', $event) }}">{{ $event->title }}</a>@if($event->is_featured)<span class="badge badge--red ml-2">Featured</span>@endif<p class="mt-1 text-xs text-stone-400">{{ $event->city }}</p></td><td class="whitespace-nowrap text-xs text-stone-600">{{ $event->starts_at?->format('j M Y · H:i') }}</td><td class="text-xs text-stone-500">{{ $event->format }}</td><td><span class="badge {{ $event->status === 'published' ? 'badge--green' : 'badge--stone' }}">{{ ucfirst($event->status) }}</span></td><td><div class="flex justify-end gap-3 text-xs font-semibold"><a class="text-forest-800 hover:underline" href="{{ route('admin.events.edit', $event) }}">Edit</a><a class="text-stone-500 hover:underline" target="_blank" rel="noopener" href="{{ config('site.frontend_url') }}/events/{{ $event->slug }}">View ↗</a></div></td></tr>
    @empty<tr><td colspan="5" class="p-8 text-center text-stone-500">No events yet.</td></tr>@endforelse</tbody>
</table></div></div>
@endsection
