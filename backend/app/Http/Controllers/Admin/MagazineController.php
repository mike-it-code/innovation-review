<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Magazine;
use App\Models\Media;
use App\Services\MediaUploader;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MagazineController extends Controller
{
    public function index()
    {
        return view('admin.magazines.index', ['magazines' => Magazine::with('coverMedia')->latest('published_at')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.magazines.form', [
            'magazine' => new Magazine(['is_current' => false]),
            'covers' => Media::where('kind', 'image')->orderByDesc('id')->get(),
            'documents' => Media::where('kind', 'document')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request, MediaUploader $uploader)
    {
        $magazine = Magazine::create($this->payload($request, new Magazine, $uploader));
        $this->normaliseCurrent($magazine);

        return redirect()->route('admin.magazines.edit', $magazine)->with('status', 'Magazine saved.');
    }

    public function edit(Magazine $magazine)
    {
        return view('admin.magazines.form', [
            'magazine' => $magazine,
            'covers' => Media::where('kind', 'image')->orderByDesc('id')->get(),
            'documents' => Media::where('kind', 'document')->orderByDesc('id')->get(),
        ]);
    }

    public function update(Request $request, Magazine $magazine, MediaUploader $uploader)
    {
        $magazine->update($this->payload($request, $magazine, $uploader));
        $this->normaliseCurrent($magazine);

        return redirect()->route('admin.magazines.edit', $magazine)->with('status', 'Magazine saved.');
    }

    public function destroy(Magazine $magazine)
    {
        $magazine->delete();

        return redirect()->route('admin.magazines.index')->with('status', 'Magazine deleted.');
    }

    private function payload(Request $request, Magazine $magazine, MediaUploader $uploader): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('magazines', 'slug')->ignore($magazine->id)],
            'volume' => ['nullable', 'string', 'max:60'],
            'issue_number' => ['nullable', 'string', 'max:60'],
            'publication_year' => ['nullable', 'integer', 'min:1900', 'max:2200'],
            'summary' => ['nullable', 'string', 'max:3000'],
            'cover_lines_text' => ['nullable', 'string', 'max:5000'],
            'published_at' => ['nullable', 'date'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'pdf_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'cover_upload' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'pdf_upload' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:30720'],
        ]);
        unset($data['cover_upload'], $data['pdf_upload']);
        $data['is_current'] = $request->boolean('is_current');
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = $magazine->exists ? $magazine->slug : Str::slug($data['title']);
        }
        $data['slug'] = $slug;
        $lines = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) ($data['cover_lines_text'] ?? '')) as $index => $line) {
            $line = trim($line);
            if ($line !== '') {
                $lines[] = ['number' => str_pad((string) (count($lines) + 1), 2, '0', STR_PAD_LEFT), 'title' => $line];
            }
        }
        $data['cover_lines'] = $lines;
        unset($data['cover_lines_text']);
        if ($request->hasFile('cover_upload')) {
            $data['cover_media_id'] = $uploader->image($request->file('cover_upload'), $data['title'].' cover')->id;
        }
        if ($request->hasFile('pdf_upload')) {
            $data['pdf_media_id'] = $uploader->document($request->file('pdf_upload'), $data['title'])->id;
        }

        return collect($data)->only((new Magazine)->getFillable())->all();
    }

    private function normaliseCurrent(Magazine $magazine): void
    {
        if ($magazine->is_current) {
            Magazine::where('id', '!=', $magazine->id)->update(['is_current' => false]);
        }
    }
}
