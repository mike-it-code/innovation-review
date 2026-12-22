@extends('admin.layouts.app')
@section('title', 'Subscribers')
@section('content')
<p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">The Daily Brief</p>
<h1 class="mt-1 font-serif text-5xl tracking-tight">Subscribers</h1>
<p class="mt-2 text-sm text-stone-500">Email addresses collected from the public newsletter form.</p>
<div class="admin-card mt-6 overflow-hidden"><div class="overflow-x-auto"><table class="admin-table">
    <thead><tr><th>Email address</th><th>Subscribed</th><th></th></tr></thead>
    <tbody>@forelse($subscribers as $subscriber)
        <tr><td class="font-medium">{{ $subscriber->email }}</td><td class="text-xs text-stone-400">{{ $subscriber->created_at->format('j M Y · H:i') }}</td><td><form class="text-right" method="POST" action="{{ route('admin.subscribers.destroy', $subscriber) }}" data-confirm="Remove this subscriber?">@csrf @method('DELETE')<button class="text-xs font-semibold text-red-700 hover:underline">Remove</button></form></td></tr>
    @empty<tr><td colspan="3" class="p-8 text-center text-stone-500">No subscribers yet.</td></tr>@endforelse</tbody>
</table></div>@if($subscribers->hasPages())<div class="border-t border-stone-100 px-4 py-3">{{ $subscribers->links() }}</div>@endif</div>
@endsection
