@extends('admin.layouts.app')

@section('title', $article->exists ? 'Edit article' : 'New article')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <div>
        <a class="text-xs font-semibold text-stone-500 underline underline-offset-4" href="{{ route('admin.articles.index') }}">← All articles</a>
        <h1 class="mt-2 font-serif text-5xl tracking-tight">{{ $article->exists ? 'Edit article' : 'New article' }}</h1>
        @if ($article->exists)
            <p class="mt-1 text-sm text-stone-500">Last saved {{ $article->updated_at->diffForHumans() }}</p>
        @endif
    </div>
    @if ($article->exists)
        <a class="btn-admin btn-admin--secondary" target="_blank" rel="noopener" href="{{ $article->pdf_media_id ? url($article->pdfMedia->url) : config('site.frontend_url').'/articles/'.$article->slug }}">View on site ↗</a>
    @endif
</div>

<form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data" class="mt-6 space-y-6">
    @csrf
    @if ($article->exists) @method('PUT') @endif

    <section class="admin-card p-5 md:p-6">
        <h2 class="font-serif text-2xl">The story</h2>
        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            <div class="lg:col-span-2">
                <label class="field-label" for="title">Headline</label>
                <input class="field-input" id="title" name="title" value="{{ old('title', $article->title) }}" required maxlength="255" placeholder="Write the headline">
            </div>
            <div>
                <label class="field-label" for="slug">URL slug</label>
                <input class="field-input" id="slug" name="slug" value="{{ old('slug', $article->slug) }}" placeholder="auto-generated from the title" pattern="[a-z0-9]+(?:-[a-z0-9]+)*">
                <p class="field-help">Lowercase words and hyphens only. Leave blank to generate from the headline.</p>
            </div>
            <div>
                <label class="field-label" for="category_id">Desk / category</label>
                <select class="field-input" id="category_id" name="category_id" required>
                    <option value="">Choose a category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $article->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                <p class="field-help">Manage categories from the <a class="underline" href="{{ route('admin.categories.index') }}">Categories</a> tab.</p>
            </div>
            <div>
                <label class="field-label" for="display_type">Display type</label>
                <input class="field-input" id="display_type" name="display_type" value="{{ old('display_type', $article->display_type) }}" list="displayTypes" required>
                <datalist id="displayTypes"><option>Analysis</option><option>Case study</option><option>Insight</option><option>Special report</option><option>Commentary</option><option>Interview</option></datalist>
            </div>
            <div>
                <label class="field-label" for="layout">Article layout</label>
                <select class="field-input" id="layout" name="layout">
                    <option value="standard" @selected(old('layout', $article->layout) === 'standard')>Standard article</option>
                    <option value="special_report" @selected(old('layout', $article->layout) === 'special_report')>Special report (raw HTML)</option>
                </select>
                <p class="field-help">Special reports reopen with an HTML source editor so tables, charts and key figures are preserved.</p>
            </div>
            <div>
                <label class="field-label" for="author_name">Byline</label>
                <input class="field-input" id="author_name" name="author_name" value="{{ old('author_name', $article->author_name) }}" placeholder="Innovation Review Desk">
            </div>
            <div>
                <label class="field-label" for="read_time_minutes">Read time (minutes)</label>
                <input class="field-input" type="number" min="1" max="180" id="read_time_minutes" name="read_time_minutes" value="{{ old('read_time_minutes', $article->read_time_minutes) }}" placeholder="e.g. 6">
            </div>
            <div class="lg:col-span-2">
                <label class="field-label" for="dek">Standfirst / summary</label>
                <textarea class="field-input" id="dek" name="dek" rows="3" placeholder="A short introduction shown on cards and under the headline">{{ old('dek', $article->dek) }}</textarea>
            </div>
        </div>
    </section>

    <section class="admin-card p-5 md:p-6">
        <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="font-serif text-2xl">Article body</h2>
            @if ($article->layout === 'special_report')
                <span class="badge badge--red">Special report · HTML source</span>
            @else
                <span class="badge badge--stone">Rich text</span>
            @endif
        </div>
        <div class="mt-4">
            @if ($article->layout === 'special_report')
                <label class="field-label" for="body_html">Body HTML</label>
                <textarea class="field-input font-mono text-xs leading-6" id="body_html" name="body_html" rows="30" spellcheck="false">{{ old('body_html', $article->body_html) }}</textarea>
                <p class="field-help">This special report uses raw HTML to keep its key figures, data tables and charts. Use headings &lt;h2 id="…"&gt; for the “In this story” contents. Images are available from the Media library.</p>
            @else
                <label class="field-label" for="body_html">Body</label>
                <textarea class="field-input" id="body_html" name="body_html" data-rich-editor rows="18" placeholder="Write the story…">{{ old('body_html', $article->body_html) }}</textarea>
                <p class="field-help">Use the toolbar to format headings, lists, quotes, links and inline images (JPG, PNG, WebP, AVIF). HTML is sanitised when saved.</p>
            @endif
        </div>
    </section>

    <section class="admin-card p-5 md:p-6">
        <h2 class="font-serif text-2xl">Images &amp; attachments</h2>
        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            <div>
                <label class="field-label" for="hero_media_id">Lead image</label>
                @if ($article->heroMedia)
                    <img src="{{ url($article->heroMedia->url) }}" alt="{{ $article->heroMedia->alt_text }}" class="mb-3 h-36 w-full rounded-xl object-cover">
                @endif
                <select class="field-input" id="hero_media_id" name="hero_media_id">
                    <option value="">No lead image selected</option>
                    @foreach ($images as $image)
                        <option value="{{ $image->id }}" @selected((string) old('hero_media_id', $article->hero_media_id) === (string) $image->id)>{{ $image->title ?: $image->original_name }} (#{{ $image->id }})</option>
                    @endforeach
                </select>
                <label class="field-label mt-4" for="hero_upload">Or upload a new lead image</label>
                <input class="field-input" type="file" id="hero_upload" name="hero_upload" accept="image/jpeg,image/png,image/webp,image/avif">
                <p class="field-help">JPG, PNG, WebP or AVIF, up to 8 MB.</p>
            </div>
            <div>
                <label class="field-label" for="pdf_media_id">Attached PDF (optional)</label>
                <select class="field-input" id="pdf_media_id" name="pdf_media_id">
                    <option value="">No PDF — link goes to the article page</option>
                    @foreach ($documents as $document)
                        <option value="{{ $document->id }}" @selected((string) old('pdf_media_id', $article->pdf_media_id) === (string) $document->id)>{{ $document->original_name }} (#{{ $document->id }})</option>
                    @endforeach
                </select>
                <label class="field-label mt-4" for="pdf_upload">Or upload a new PDF</label>
                <input class="field-input" type="file" id="pdf_upload" name="pdf_upload" accept="application/pdf">
                <p class="field-help">When a PDF is attached, every card and link opens that document in a new tab (max 20 MB).</p>
            </div>
        </div>
    </section>

    <section class="admin-card p-5 md:p-6">
        <h2 class="font-serif text-2xl">Where it appears</h2>
        <p class="mt-1 text-sm text-stone-500">Tick a placement and set its order. Lower numbers appear first. Only one article can be the main story or the archive pick.</p>
        <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
            @php
                $placements = [
                    ['name' => 'is_main', 'label' => 'Main story', 'hint' => 'The lead story at the top of the homepage', 'position' => null],
                    ['name' => 'is_briefing', 'label' => 'The Briefing', 'hint' => 'Teaser in the right-hand briefing rail', 'position' => 'briefing_position'],
                    ['name' => 'show_in_stories', 'label' => 'Stories & insights', 'hint' => 'The filterable grid of latest stories', 'position' => 'story_position'],
                    ['name' => 'is_editor_pick', 'label' => 'Editor’s selection', 'hint' => 'Editors’ reading list in the stories rail', 'position' => 'editor_position'],
                    ['name' => 'is_archive_pick', 'label' => 'From the archive', 'hint' => 'The archive feature beside Editor’s selection', 'position' => null],
                    ['name' => 'show_in_reports', 'label' => 'Research & reports', 'hint' => 'Listed below the special report feature', 'position' => 'report_position'],
                    ['name' => 'show_in_resources', 'label' => 'Resources library', 'hint' => 'Shown in the Resources section and archive listing', 'position' => 'resource_position'],
                ];
            @endphp
            @foreach ($placements as $item)
                <div class="rounded-xl border border-stone-200 bg-stone-50/50 p-4">
                    <label class="flex items-start gap-2 text-sm font-medium text-stone-800">
                        <input type="checkbox" name="{{ $item['name'] }}" value="1" class="mt-0.5 h-4 w-4" @checked(old($item['name'], $article->{$item['name']}))>
                        <span>{{ $item['label'] }}<span class="mt-1 block text-xs font-normal leading-5 text-stone-500">{{ $item['hint'] }}</span></span>
                    </label>
                    @if ($item['position'])
                        <label class="field-label mt-3" for="{{ $item['position'] }}">Order</label>
                        <input class="field-input max-w-24" type="number" min="1" max="99" id="{{ $item['position'] }}" name="{{ $item['position'] }}" value="{{ old($item['position'], $article->{$item['position']}) }}">
                    @endif
                    @if ($item['name'] === 'show_in_resources')
                        <label class="mt-3 flex items-center gap-2 text-xs text-stone-600"><input type="checkbox" name="resource_featured" value="1" class="h-4 w-4" @checked(old('resource_featured', $article->resource_featured))> Feature as a Resources card</label>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    <section class="admin-card p-5 md:p-6">
        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label class="field-label" for="status">Status</label>
                <select class="field-input" id="status" name="status">
                    <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft — not public</option>
                    <option value="published" @selected(old('status', $article->status) === 'published')>Published — live on the site</option>
                </select>
            </div>
            <div>
                <label class="field-label" for="published_at">Publication date &amp; time</label>
                <input class="field-input" type="datetime-local" id="published_at" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}">
                <p class="field-help">Leave blank to use the moment it is first published.</p>
            </div>
        </div>
        <div class="mt-6 flex flex-wrap items-center gap-3 border-t border-stone-100 pt-5">
            <button class="btn-admin btn-admin--primary" type="submit">{{ $article->exists ? 'Save changes' : 'Create article' }}</button>
            <a class="btn-admin btn-admin--secondary" href="{{ route('admin.articles.index') }}">Cancel</a>
        </div>
    </section>
</form>

@if ($article->exists)
    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" class="mt-6" data-confirm="Delete “{{ $article->title }}”? This cannot be undone.">
        @csrf @method('DELETE')
        <button class="btn-admin btn-admin--danger" type="submit">Delete article</button>
    </form>
@endif
@endsection
