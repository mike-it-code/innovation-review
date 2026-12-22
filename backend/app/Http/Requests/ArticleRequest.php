<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $id = $this->route('article')?->id;

        return [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'unique:articles,slug,'.$id],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'dek' => ['nullable', 'string', 'max:4000'],
            'body_html' => ['nullable', 'string'],
            'author_name' => ['nullable', 'string', 'max:255'],
            'read_time_minutes' => ['nullable', 'integer', 'min:1', 'max:180'],
            'display_type' => ['required', 'string', 'max:48'],
            'layout' => ['required', 'in:standard,special_report'],
            'status' => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'hero_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'pdf_media_id' => ['nullable', 'integer', 'exists:media,id'],
            'hero_upload' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:8192'],
            'pdf_upload' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:20480'],
            'briefing_position' => ['nullable', 'integer', 'min:1', 'max:99'],
            'story_position' => ['nullable', 'integer', 'min:1', 'max:99'],
            'editor_position' => ['nullable', 'integer', 'min:1', 'max:99'],
            'report_position' => ['nullable', 'integer', 'min:1', 'max:99'],
            'resource_position' => ['nullable', 'integer', 'min:1', 'max:99'],
        ];
    }
}
