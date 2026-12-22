<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Event;
use App\Models\Magazine;
use App\Models\Media;
use App\Models\NewsletterSubscriber;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContentController extends Controller
{
    public function home(): JsonResponse
    {
        $articles = Article::published()->with(['category', 'heroMedia', 'pdfMedia']);
        $hero = (clone $articles)->where('is_main', true)->orderByDesc('published_at')->first()
            ?? (clone $articles)->orderByDesc('published_at')->firstOrFail();
        $stories = (clone $articles)->where('show_in_stories', true)
            ->orderBy('story_position')->orderByDesc('published_at')->get();
        $briefing = (clone $articles)->where('is_briefing', true)
            ->orderBy('briefing_position')->orderByDesc('published_at')->get();
        $editor = (clone $articles)->where('is_editor_pick', true)
            ->orderBy('editor_position')->orderByDesc('published_at')->get();
        $reports = (clone $articles)->where('show_in_reports', true)
            ->orderBy('report_position')->orderByDesc('published_at')->get();
        $resources = (clone $articles)->where('show_in_resources', true)
            ->orderBy('resource_position')->orderByDesc('published_at')->get();
        $archivePick = (clone $articles)->where('is_archive_pick', true)->first();
        $magazine = Magazine::with(['coverMedia', 'pdfMedia'])->where('is_current', true)->first()
            ?? Magazine::with(['coverMedia', 'pdfMedia'])->latest()->first();
        $eventList = Event::published()->with('heroMedia')->orderBy('starts_at')->get();
        $about = Page::where('slug', 'about')->where('status', 'published')->first();
        $settings = Setting::query()->orderBy('position')->get()->mapWithKeys(fn ($s) => [$s->key => $s->value]);

        return response()->json([
            'site' => [
                'name' => 'Innovation Review',
                'tagline' => $settings['site_tagline'] ?? 'Showcasing Africa’s Novelty.',
                'description' => $settings['site_description'] ?? '',
                'email' => $settings['contact_email'] ?? '',
                'phone' => $settings['contact_phone'] ?? '',
            ],
            'settings' => $settings,
            'hero' => $hero ? [...$this->story($hero), 'toc' => $this->toc($hero->body_html)] : null,
            'briefing' => $briefing->map(fn ($a) => $this->story($a))->values(),
            'stories' => $stories->map(fn ($a) => $this->story($a))->values(),
            'filters' => $stories->pluck('category')->filter()->unique('slug')->sortBy('position')->values()
                ->map(fn ($c) => ['name' => $c->name, 'slug' => $c->slug, 'color_key' => $c->color_key])->values(),
            'editor_picks' => $editor->map(fn ($a) => $this->story($a))->values(),
            'archive_pick' => $archivePick ? $this->story($archivePick) : null,
            'report_list' => $reports->map(fn ($a) => $this->story($a))->values(),
            'resources_featured' => $resources->where('resource_featured', true)->map(fn ($a) => $this->story($a))->values(),
            'resources_more' => $resources->where('resource_featured', false)->map(fn ($a) => $this->story($a))->values(),
            'magazine' => $magazine ? $this->magazine($magazine) : null,
            'events' => $eventList->map(fn ($e) => $this->eventData($e))->values(),
            'about' => $about ? ['title' => $about->title, 'slug' => $about->slug, 'excerpt' => $about->excerpt] : null,
        ]);
    }

    public function article(string $slug): JsonResponse
    {
        $article = Article::published()->with(['category', 'heroMedia', 'pdfMedia'])->where('slug', $slug)->firstOrFail();

        $related = Article::published()->with(['category', 'heroMedia', 'pdfMedia'])
            ->where('id', '!=', $article->id)
            ->when($article->isPdf(), fn ($q) => $q->where('show_in_reports', true)->orderBy('report_position'))
            ->when(! $article->isPdf(), fn ($q) => $q->where('show_in_stories', true)->orderBy('story_position'))
            ->take(3)->get();

        return response()->json([
            'article' => [...$this->story($article), 'body_html' => $this->absoluteMedia($article->body_html ?? ''), 'toc' => $this->toc($article->body_html), 'layout' => $article->layout],
            'related' => $related->map(fn ($a) => $this->story($a))->values(),
        ]);
    }

    public function page(string $slug): JsonResponse
    {
        $page = Page::with('heroMedia')->where('slug', $slug)->where('status', 'published')->firstOrFail();

        return response()->json(['page' => [
            'title' => $page->title, 'slug' => $page->slug, 'excerpt' => $page->excerpt,
            'body_html' => $this->absoluteMedia($page->body_html ?? ''),
            'meta_title' => $page->meta_title, 'meta_description' => $page->meta_description,
            'hero_image' => $page->heroMedia ? $this->media($page->heroMedia) : null,
        ]]);
    }

    public function events(): JsonResponse
    {
        $events = Event::published()->with('heroMedia')->orderBy('starts_at')->get();

        return response()->json(['events' => $events->map(fn ($e) => $this->eventData($e))->values()]);
    }

    public function event(string $slug): JsonResponse
    {
        $event = Event::published()->with('heroMedia')->where('slug', $slug)->firstOrFail();

        return response()->json(['event' => [...$this->eventData($event), 'body_html' => $this->absoluteMedia($event->body_html ?? '')]]);
    }

    public function category(string $slug): JsonResponse
    {
        $category = \App\Models\Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $articles = Article::published()->with(['category', 'heroMedia', 'pdfMedia'])
            ->where('category_id', $category->id)->orderByDesc('published_at')->orderBy('title')->get();

        return response()->json([
            'category' => ['name' => $category->name, 'slug' => $category->slug, 'description' => $category->description, 'color_key' => $category->color_key],
            'articles' => $articles->map(fn ($a) => $this->story($a))->values(),
        ]);
    }

    public function search(Request $request): JsonResponse
    {
        $q = trim((string) $request->query('q', ''));
        if (mb_strlen($q) < 2) {
            return response()->json(['query' => $q, 'results' => []]);
        }
        $q = mb_substr($q, 0, 100);
        $escaped = addcslashes($q, '%_\\');

        $results = Article::published()->with(['category', 'heroMedia', 'pdfMedia'])
            ->where(function (Builder $query) use ($escaped) {
                $query->where('title', 'like', "%{$escaped}%")
                    ->orWhere('dek', 'like', "%{$escaped}%")
                    ->orWhere('body_html', 'like', "%{$escaped}%")
                    ->orWhere('display_type', 'like', "%{$escaped}%")
                    ->orWhereHas('category', fn (Builder $c) => $c->where('name', 'like', "%{$escaped}%"));
            })
            ->orderByRaw("case when title like ? then 0 else 1 end", ["%{$escaped}%"])
            ->orderByDesc('published_at')->limit(20)->get();

        return response()->json(['query' => $q, 'results' => $results->map(fn ($a) => $this->story($a))->values()]);
    }

    public function newsletter(Request $request): JsonResponse
    {
        $data = $request->validate(['email' => ['required', 'email:rfc', 'max:255']]);
        NewsletterSubscriber::updateOrCreate(
            ['email' => mb_strtolower(trim($data['email']))],
            ['ip_address' => $request->ip()]
        );

        return response()->json(['message' => 'You are on the list. Watch your inbox for the Daily Brief.'], 201);
    }

    private function story(Article $article): array
    {
        $image = $article->heroMedia ? $this->media($article->heroMedia) : null;
        $pdf = $article->pdfMedia ? $this->absoluteUrl($article->pdfMedia->url) : null;
        $category = $article->category;

        return [
            'id' => $article->id, 'slug' => $article->slug, 'title' => $article->title, 'dek' => $article->dek,
            'type' => $article->display_type, 'layout' => $article->layout,
            'category' => $category ? ['name' => $category->name, 'slug' => $category->slug, 'color_key' => $category->color_key] : null,
            'image' => $image, 'author' => $article->author_name, 'read_time' => $article->read_time_minutes,
            'published_at' => $article->published_at?->toIso8601String(),
            'date_short' => $article->published_at?->format('j M Y'),
            'date_long' => $article->published_at?->format('j F Y'),
            'is_pdf' => $article->isPdf(), 'pdf_url' => $pdf,
            'url' => $pdf ?? '/articles/'.$article->slug, 'path' => '/articles/'.$article->slug,
            'is_main' => (bool) $article->is_main,
        ];
    }

    private function media(Media $media): array
    {
        return [
            'id' => $media->id, 'url' => $this->absoluteUrl($media->url), 'alt' => $media->alt_text ?? $media->title ?? '',
            'width' => $media->width, 'height' => $media->height, 'kind' => $media->kind, 'original_name' => $media->original_name,
        ];
    }

    private function magazine(Magazine $magazine): array
    {
        return [
            'id' => $magazine->id, 'slug' => $magazine->slug, 'title' => $magazine->title, 'volume' => $magazine->volume,
            'issue_number' => $magazine->issue_number, 'publication_year' => $magazine->publication_year,
            'summary' => $magazine->summary, 'cover_lines' => $magazine->cover_lines ?? [],
            'cover_url' => $magazine->coverMedia ? $this->absoluteUrl($magazine->coverMedia->url) : null,
            'pdf_url' => $magazine->pdfMedia ? $this->absoluteUrl($magazine->pdfMedia->url) : null,
        ];
    }

    private function eventData(Event $event): array
    {
        return [
            'id' => $event->id, 'slug' => $event->slug, 'title' => $event->title, 'summary' => $event->summary,
            'format' => $event->format, 'venue' => $event->venue, 'city' => $event->city,
            'starts_at' => $event->starts_at?->toIso8601String(), 'ends_at' => $event->ends_at?->toIso8601String(),
            'start_day' => $event->starts_at?->format('j'), 'start_month' => $event->starts_at?->format('M Y'),
            'registration_url' => $event->registration_url, 'is_featured' => (bool) $event->is_featured,
            'image' => $event->heroMedia ? $this->media($event->heroMedia) : null,
            'url' => '/events/'.$event->slug,
        ];
    }

    private function toc(?string $html): array
    {
        if (! $html) {
            return [];
        }
        preg_match_all('/<h2[^>]*\bid="([^"]+)"[^>]*>(.*?)<\/h2>/si', $html, $matches, PREG_SET_ORDER);

        return collect($matches)->map(fn ($m) => [
            'id' => $m[1], 'label' => trim(html_entity_decode(strip_tags($m[2]))),
        ])->values()->all();
    }

    private function absoluteUrl(string $path): string
    {
        return str_starts_with($path, 'http') ? $path : url($path);
    }

    private function absoluteMedia(string $html): string
    {
        return str_replace('src="/media/', 'src="'.url('/media').'/', $html);
    }
}
