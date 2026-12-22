@extends('admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">{{ now()->format('l, j F Y') }}</p>
        <h1 class="mt-1 font-serif text-5xl tracking-tight text-stone-900">Editorial desk</h1>
        <p class="mt-2 text-sm text-stone-500">Everything published on Innovation Review starts here.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a class="btn-admin btn-admin--primary" href="{{ route('admin.articles.create') }}">+ New article</a>
        <a class="btn-admin btn-admin--secondary" href="{{ route('admin.media.index') }}">Upload media</a>
    </div>
</div>

<div class="mt-8 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
    @foreach ([['Published articles', $counts['published'], 'admin.articles.index'], ['Drafts', $counts['articles'] - $counts['published'], 'admin.articles.index'], ['Media files', $counts['media'], 'admin.media.index'], ['Newsletter subscribers', $counts['subscribers'], 'admin.subscribers.index']] as [$label, $value, $route])
        <a href="{{ route($route) }}" class="admin-card block p-5 transition hover:-translate-y-0.5 hover:shadow-lg">
            <p class="text-[0.66rem] font-semibold uppercase tracking-[0.18em] text-stone-500">{{ $label }}</p>
            <p class="mt-2 font-serif text-5xl text-forest-900">{{ $value }}</p>
        </a>
    @endforeach
</div>

<div class="mt-8 grid gap-6 xl:grid-cols-[1.35fr_0.65fr]">
    <section class="admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-stone-100 px-5 py-4">
            <h2 class="font-serif text-2xl">Recently edited</h2>
            <a class="text-xs font-semibold text-forest-800 underline underline-offset-4" href="{{ route('admin.articles.index') }}">All articles →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead><tr><th>Article</th><th>Desk</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse ($recent as $article)
                    <tr>
                        <td>
                            <a class="font-medium text-stone-900 hover:text-forest-700" href="{{ route('admin.articles.edit', $article) }}">{{ $article->title }}</a>
                            <p class="mt-1 text-xs text-stone-400">{{ $article->display_type }} · updated {{ $article->updated_at->diffForHumans() }}</p>
                        </td>
                        <td class="whitespace-nowrap text-stone-500">{{ $article->category?->name ?? '—' }}</td>
                        <td><span class="badge {{ $article->status === 'published' ? 'badge--green' : 'badge--stone' }}">{{ ucfirst($article->status) }}</span></td>
                        <td class="text-right"><a class="text-xs font-semibold text-forest-800 hover:underline" href="{{ route('admin.articles.edit', $article) }}">Edit</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-8 text-center text-stone-500">No articles yet. <a class="underline" href="{{ route('admin.articles.create') }}">Create the first one.</a></td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <aside class="space-y-6">
        <section class="admin-card p-5">
            <h2 class="font-serif text-2xl">Quick actions</h2>
            <div class="mt-4 grid gap-2 text-sm">
                <a class="flex items-center justify-between rounded-lg bg-ivory px-3 py-2.5 hover:bg-emerald-50" href="{{ route('admin.articles.create') }}"><span>Write an article</span><span>→</span></a>
                <a class="flex items-center justify-between rounded-lg bg-ivory px-3 py-2.5 hover:bg-emerald-50" href="{{ route('admin.events.create') }}"><span>Add an event</span><span>→</span></a>
                <a class="flex items-center justify-between rounded-lg bg-ivory px-3 py-2.5 hover:bg-emerald-50" href="{{ route('admin.magazines.create') }}"><span>Add a magazine issue</span><span>→</span></a>
                <a class="flex items-center justify-between rounded-lg bg-ivory px-3 py-2.5 hover:bg-emerald-50" href="{{ route('admin.settings.index') }}"><span>Edit site text</span><span>→</span></a>
            </div>
        </section>
        <section class="admin-card p-5">
            <h2 class="font-serif text-2xl">Upcoming events</h2>
            <div class="mt-3 space-y-3">
                @forelse ($upcoming as $event)
                    <a class="block rounded-lg border border-stone-100 p-3 hover:border-emerald-200" href="{{ route('admin.events.edit', $event) }}">
                        <span class="text-xs font-medium text-stone-400">{{ $event->starts_at?->format('j M Y') }} · {{ $event->format }}</span>
                        <span class="mt-0.5 block text-sm font-medium">{{ $event->title }}</span>
                    </a>
                @empty
                    <p class="text-sm text-stone-500">No events yet.</p>
                @endforelse
            </div>
        </section>
        <p class="px-1 text-xs leading-5 text-stone-400">Tip: publish an article by setting its status to Published and ticking the homepage sections where it should appear.</p>
    </aside>
</div>
@endsection
