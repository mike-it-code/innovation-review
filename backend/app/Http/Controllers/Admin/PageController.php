<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Page;
use App\Services\MediaUploader;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PageController extends Controller
{
    public function index()
    {
        return view('admin.pages.index', ['pages' => Page::latest('updated_at')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.pages.form', [
            'page' => new Page(['status' => 'published']),
            'images' => Media::where('kind', 'image')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request, MediaUploader $uploader)
    {
        $page = Page::create($this->payload($request, new Page, $uploader));

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page created.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form', ['page' => $page, 'images' => Media::where('kind', 'image')->orderByDesc('id')->get()]);
    }

    public function update(Request $request, Page $page, MediaUploader $uploader)
    {
        $page->update($this->payload($request, $page, $uploader));

        return redirect()->route('admin.pages.edit', $page)->with('status', 'Page saved.');
    }

    public function destroy(Page $page)
    {
        if ($page->slug === 'about') {
            return back()->withErrors(['page' => 'The About page is linked from the public homepage and cannot be deleted.']);
        }
        $page->delete();

        return redirect()->route('admin.pages.index')->with('status', 'Page deleted.');
    }

    private function payload(Request $request, Page $page, MediaUploader $uploader): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('pages', 'slug')->ignore($page->id)],
            'excerpt' => ['nullable', 'string', 'max:3000'],
            'body_html' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:draft,published'],
            'hero_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'hero_upload' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
        ]);
        unset($data['hero_upload']);
        $data['body_html'] = HtmlSanitizer::clean($data['body_html'] ?? '');
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = $page->exists ? $page->slug : Str::slug($data['title']);
        }
        $data['slug'] = $slug;
        if ($request->hasFile('hero_upload')) {
            $data['hero_media_id'] = $uploader->image($request->file('hero_upload'), $data['title'])->id;
        }

        return $data;
    }
}
