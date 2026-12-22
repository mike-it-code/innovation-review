@extends('admin.layouts.app')
@section('title', 'Pages')
@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div><p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Site content</p><h1 class="mt-1 font-serif text-5xl tracking-tight">Pages</h1><p class="mt-2 text-sm text-stone-500">About us and other standing pages that are not tied to a date or issue.</p></div>
    <a class="btn-admin btn-admin--primary" href="{{ route('admin.pages.create') }}">+ New page</a>
</div>
<div class="admin-card mt-6 overflow-hidden"><div class="overflow-x-auto"><table class="admin-table">
    <thead><tr><th>Title</th><th>Address</th><th>Status</th><th>Updated</th><th></th></tr></thead>
    <tbody>@forelse($pages as $page)
        <tr><td><a class="font-medium hover:text-forest-700" href="{{ route('admin.pages.edit', $page) }}">{{ $page->title }}</a></td><td class="font-mono text-xs text-stone-500">/{{ $page->slug }}</td><td><span class="badge {{ $page->status === 'published' ? 'badge--green' : 'badge--stone' }}">{{ ucfirst($page->status) }}</span></td><td class="whitespace-nowrap text-xs text-stone-400">{{ $page->updated_at->format('j M Y') }}</td><td><div class="flex justify-end gap-3 text-xs font-semibold"><a class="text-forest-800 hover:underline" href="{{ route('admin.pages.edit', $page) }}">Edit</a><a class="text-stone-500 hover:underline" target="_blank" rel="noopener" href="{{ config('site.frontend_url') }}/{{ $page->slug }}">View ↗</a></div></td></tr>
    @empty<tr><td colspan="5" class="p-8 text-center text-stone-500">No pages yet.</td></tr>@endforelse</tbody>
</table></div></div>
@endsection
