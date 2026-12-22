<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Media;
use App\Services\MediaUploader;
use App\Support\HtmlSanitizer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EventController extends Controller
{
    public function index()
    {
        return view('admin.events.index', ['events' => Event::orderBy('starts_at')->paginate(15)]);
    }

    public function create()
    {
        return view('admin.events.form', [
            'event' => new Event(['status' => 'draft', 'starts_at' => now()->addMonth()->setTime(9, 0)]),
            'images' => Media::where('kind', 'image')->orderByDesc('id')->get(),
        ]);
    }

    public function store(Request $request, MediaUploader $uploader)
    {
        $event = Event::create($this->payload($request, new Event, $uploader));

        return redirect()->route('admin.events.edit', $event)->with('status', 'Event created.');
    }

    public function edit(Event $event)
    {
        return view('admin.events.form', ['event' => $event, 'images' => Media::where('kind', 'image')->orderByDesc('id')->get()]);
    }

    public function update(Request $request, Event $event, MediaUploader $uploader)
    {
        $event->update($this->payload($request, $event, $uploader));

        return redirect()->route('admin.events.edit', $event)->with('status', 'Event saved.');
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Event deleted.');
    }

    private function payload(Request $request, Event $event, MediaUploader $uploader): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('events', 'slug')->ignore($event->id)],
            'summary' => ['nullable', 'string', 'max:3000'],
            'body_html' => ['nullable', 'string'],
            'venue' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'format' => ['nullable', 'string', 'max:255'],
            'registration_url' => ['nullable', 'url', 'max:2000'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
            'status' => ['required', 'in:draft,published'],
            'is_featured' => ['nullable', 'boolean'],
            'hero_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'hero_upload' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
        ]);
        unset($data['hero_upload']);
        $data['body_html'] = HtmlSanitizer::clean($data['body_html'] ?? '');
        $data['is_featured'] = $request->boolean('is_featured');
        $slug = trim((string) ($data['slug'] ?? ''));
        if ($slug === '') {
            $slug = $event->exists ? $event->slug : Str::slug($data['title']);
        }
        $data['slug'] = $slug;
        if ($request->hasFile('hero_upload')) {
            $data['hero_media_id'] = $uploader->image($request->file('hero_upload'), $data['title'])->id;
        }

        return $data;
    }
}
