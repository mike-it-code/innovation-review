@extends('admin.layouts.app')

@section('title', 'Articles')

@section('content')
<div class="flex flex-wrap items-end justify-between gap-4">
    <div>
        <p class="text-[0.68rem] font-semibold uppercase tracking-[0.24em] text-stone-500">Content</p>
        <h1 class="mt-1 font-serif text-5xl tracking-tight">Articles</h1>
        <p class="mt-2 text-sm text-stone-500">Write stories, special reports and PDF insights, then choose where they appear on the homepage.</p>
    </div>
    <a class="btn-admin btn-admin--primary" href="{{ route('admin.articles.create') }}">+ New article</a>
</div>

<form method="GET" class="mt-6 flex flex-wrap items-end gap-3 rounded-2xl border border-stone-200 bg-white p-4">
    <div class="min-w-[220px] flex-1">
        <label class="field-label" for="q">Search titles</label>
        <input class="field-input" id="q" name="q" value="{{ request('q') }}" placeholder="Search articles…">
    </div>
    <div>
        <label class="field-label" for="status">Status</label>
        <select class="field-input" id="status" name="status">
            <option value="">All statuses</option>
            @foreach (['published' => 'Published', 'draft' => 'Draft'] as $value => $label)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="field-label" for="category">Desk</label>
        <select class="field-input" id="category" name="category">
            <option value="">All desks</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="btn-admin btn-admin--secondary" type="submit">Filter</button>
    @if (request()->hasAny(['q', 'status', 'category']))
        <a class="px-2 text-xs text-stone-500 underline underline-offset-4" href="{{ route('admin.articles.index') }}">Clear</a>
    @endif
</form>

<div class="admin-card mt-5 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="admin-table">
            <thead>
            <tr><th>Article</th><th>Desk / type</th><th>Status</th><th>Homepage placement</th><th></th></tr>
            </thead>
            <tbody>
            @forelse ($articles as $article)
                <tr>
                    <td class="min-w-[260px] max-w-sm">
                        <a class="font-medium leading-6 text-stone-900 hover:text-forest-700" href="{{ route('admin.articles.edit', $article) }}">{{ $article->title }}</a>
                        <p class="mt-1 truncate text-xs text-stone-400">/articles/{{ $article->slug }}</p>
                    </td>
                    <td class="whitespace-nowrap text-xs text-stone-500">
                        {{ $article->category?->name ?? '—' }}
                        <span class="block text-stone-400">{{ $article->display_type }}</span>
                    </td>
                    <td><span class="badge {{ $article->status === 'published' ? 'badge--green' : 'badge--stone' }}">{{ ucfirst($article->status) }}</span></td>
                    <td class="min-w-[170px]">
                        <div class="flex flex-wrap gap-1">
                            @if ($article->is_main) <span class="badge badge--red">Main</span> @endif
                            @if ($article->is_briefing) <span class="badge badge--green">Briefing</span> @endif
                            @if ($article->show_in_stories) <span class="badge badge--stone">Stories</span> @endif
                            @if ($article->is_editor_pick) <span class="badge badge--stone">Editor</span> @endif
                            @if ($article->is_archive_pick) <span class="badge badge--stone">Archive</span> @endif
                            @if ($article->show_in_reports) <span class="badge badge--green">Reports</span> @endif
                            @if ($article->show_in_resources) <span class="badge badge--stone">Resources</span> @endif
                            @if (! $article->is_main && ! $article->is_briefing && ! $article->show_in_stories && ! $article->is_editor_pick && ! $article->is_archive_pick && ! $article->show_in_reports && ! $article->show_in_resources)
                                <span class="text-xs text-stone-400">Not placed</span>
                            @endif
                        </div>
                        @if ($article->pdf_media_id) <span class="mt-1 block text-[0.68rem] text-stone-400">PDF article</span> @endif
                    </td>
                    <td>
                        <div class="flex items-center justify-end gap-3 text-xs font-semibold">
                            <a class="text-forest-800 hover:underline" href="{{ route('admin.articles.edit', $article) }}">Edit</a>
                            <a class="text-stone-500 hover:underline" target="_blank" rel="noopener" href="{{ $article->pdf_media_id ? url($article->pdfMedia->url) : config('site.frontend_url').'/articles/'.$article->slug }}">View ↗</a>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-10 text-center text-stone-500">No articles match. <a class="underline" href="{{ route('admin.articles.index') }}">Clear filters</a> or <a class="underline" href="{{ route('admin.articles.create') }}">write a new article</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if ($articles->hasPages())
        <div class="border-t border-stone-100 px-4 py-3">{{ $articles->links() }}</div>
    @endif
</div>
@endsection
