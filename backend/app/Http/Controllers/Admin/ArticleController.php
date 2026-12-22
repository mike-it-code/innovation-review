<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Services\MediaUploader;
use App\Support\HtmlSanitizer;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    private const BOOLEANS = [
        'is_main', 'is_briefing', 'show_in_stories', 'is_editor_pick',
        'is_archive_pick', 'show_in_reports', 'show_in_resources', 'resource_featured',
    ];

    public function index()
    {
        $query = Article::with('category')->orderByDesc('updated_at');
        if ($q = trim((string) request('q'))) {
            $query->where('title', 'like', '%'.addcslashes($q, '%_\\').'%');
        }
        if ($status = request('status')) {
            $query->where('status', $status);
        }
        if ($category = request('category')) {
            $query->where('category_id', $category);
        }

        return view('admin.articles.index', [
            'articles' => $query->paginate(12)->withQueryString(),
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.articles.form', $this->formData(new Article(['display_type' => 'Analysis', 'layout' => 'standard', 'status' => 'draft', 'author_name' => 'Innovation Review Desk'])));
    }

    public function store(ArticleRequest $request, MediaUploader $uploader)
    {
        $data = $this->payload($request, new Article, $uploader);
        $article = Article::create($data);
        $this->normaliseSingles($article);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article created.');
    }

    public function edit(Article $article)
    {
        return view('admin.articles.form', $this->formData($article));
    }

    public function update(ArticleRequest $request, Article $article, MediaUploader $uploader)
    {
        $data = $this->payload($request, $article, $uploader);
        $article->update($data);
        $this->normaliseSingles($article);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Article saved.');
    }

    public function destroy(Article $article)
    {
        $article->delete();

        return redirect()->route('admin.articles.index')->with('status', 'Article deleted.');
    }

    private function formData(Article $article): array
    {
        return [
            'article' => $article,
            'categories' => Category::orderBy('position')->get(),
            'images' => Media::where('kind', 'image')->orderByDesc('id')->get(),
            'documents' => Media::where('kind', 'document')->orderByDesc('id')->get(),
        ];
    }

    private function payload(ArticleRequest $request, Article $article, MediaUploader $uploader): array
    {
        $data = $request->validated();
        unset($data['hero_upload'], $data['pdf_upload']);
        $data['body_html'] = HtmlSanitizer::clean($data['body_html'] ?? '');
        foreach (self::BOOLEANS as $field) {
            $data[$field] = $request->boolean($field);
        }
        $data['slug'] = $this->uniqueSlug($data['slug'] ?? null, $data['title'], $article->id ?? null);
        if (! $article->exists && $data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }
        if ($request->hasFile('hero_upload')) {
            $data['hero_media_id'] = $uploader->image($request->file('hero_upload'), $data['title'])->id;
        }
        if ($request->hasFile('pdf_upload')) {
            $data['pdf_media_id'] = $uploader->document($request->file('pdf_upload'), $data['title'])->id;
        }
        if (empty($data['author_name'])) {
            $data['author_name'] = 'Innovation Review Desk';
        }

        return collect($data)->only((new Article)->getFillable())->all();
    }

    private function uniqueSlug(?string $slug, string $title, ?int $ignoreId): string
    {
        $slug = trim((string) $slug);
        $slug = $slug !== '' ? $slug : Str::slug($title);
        if ($slug === '') {
            $slug = 'article-'.now()->format('YmdHis');
        }
        $base = $slug;
        $n = 2;
        while (Article::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$n++;
        }

        return $slug;
    }

    private function normaliseSingles(Article $article): void
    {
        if ($article->is_main) {
            Article::where('id', '!=', $article->id)->update(['is_main' => false]);
        }
        if ($article->is_archive_pick) {
            Article::where('id', '!=', $article->id)->update(['is_archive_pick' => false]);
        }
    }
}
