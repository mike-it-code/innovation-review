<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Event;
use App\Models\Magazine;
use App\Models\Media;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        $data = json_decode(file_get_contents(database_path('seeders/data/content.json')), true, flags: JSON_THROW_ON_ERROR);
        $disk = Storage::disk('public');
        $disk->makeDirectory('seed');

        foreach ($data['categories'] as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        $mediaByKey = [];
        $assetDir = database_path('seeders/assets');
        foreach ($data['media'] as $item) {
            $source = $assetDir.'/'.basename($item['path']);
            if (! is_file($source)) {
                throw new \RuntimeException("Seed asset missing: {$source}");
            }
            $destination = $disk->path($item['path']);
            if (! is_file($destination) || filesize($destination) !== filesize($source)) {
                if (! is_dir(dirname($destination))) {
                    mkdir(dirname($destination), 0755, true);
                }
                copy($source, $destination);
            }
            $mediaByKey[$item['key']] = Media::updateOrCreate(
                ['path' => $item['path']],
                [
                    'disk' => 'public', 'original_name' => $item['original_name'], 'mime_type' => $item['mime_type'],
                    'kind' => $item['kind'], 'size' => $item['size'], 'width' => $item['width'], 'height' => $item['height'],
                    'alt_text' => $item['alt_text'] ?? null, 'title' => $item['title'] ?? null,
                ]
            );
        }

        foreach ($data['articles'] as $item) {
            $body = $item['body_html'] ?? null;
            if ($body) {
                foreach ($mediaByKey as $key => $media) {
                    $body = str_replace('{{media:'.$key.'}}', $media->url, $body);
                }
            }
            Article::updateOrCreate(['slug' => $item['slug']], [
                'category_id' => Category::where('slug', $item['category_slug'])->value('id'),
                'hero_media_id' => $item['hero_key'] ? $mediaByKey[$item['hero_key']]->id : null,
                'pdf_media_id' => $item['pdf_key'] ? $mediaByKey[$item['pdf_key']]->id : null,
                'title' => $item['title'], 'dek' => $item['dek'], 'body_html' => $body,
                'author_name' => $item['author_name'], 'read_time_minutes' => $item['read_time_minutes'],
                'display_type' => $item['display_type'], 'layout' => $item['layout'], 'status' => $item['status'],
                'published_at' => $item['published_at'],
                'is_main' => $item['is_main'], 'is_briefing' => $item['is_briefing'], 'briefing_position' => $item['briefing_position'],
                'show_in_stories' => $item['show_in_stories'], 'story_position' => $item['story_position'],
                'is_editor_pick' => $item['is_editor_pick'], 'editor_position' => $item['editor_position'],
                'is_archive_pick' => $item['is_archive_pick'], 'show_in_reports' => $item['show_in_reports'],
                'report_position' => $item['report_position'], 'show_in_resources' => $item['show_in_resources'],
                'resource_featured' => $item['resource_featured'], 'resource_position' => $item['resource_position'],
            ]);
        }

        foreach ($data['pages'] as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }

        $mag = $data['magazine'];
        Magazine::updateOrCreate(['slug' => $mag['slug']], [
            'title' => $mag['title'], 'volume' => $mag['volume'], 'issue_number' => $mag['issue_number'],
            'publication_year' => $mag['publication_year'], 'summary' => $mag['summary'],
            'cover_lines' => $mag['cover_lines'], 'is_current' => $mag['is_current'], 'published_at' => $mag['published_at'],
            'cover_media_id' => $mediaByKey[$mag['cover_key']]->id, 'pdf_media_id' => $mediaByKey[$mag['pdf_key']]->id,
        ]);

        foreach ($data['events'] as $event) {
            Event::updateOrCreate(['slug' => $event['slug']], [
                'title' => $event['title'], 'summary' => $event['summary'], 'body_html' => $event['body_html'],
                'venue' => $event['venue'], 'city' => $event['city'], 'format' => $event['format'],
                'starts_at' => $event['starts_at'], 'ends_at' => $event['ends_at'], 'is_featured' => $event['is_featured'],
                'hero_media_id' => $event['hero_key'] ? $mediaByKey[$event['hero_key']]->id : null, 'status' => $event['status'],
            ]);
        }

        foreach ($data['settings'] as $setting) {
            Setting::updateOrCreate(['key' => $setting['key']], [
                'value' => $setting['value'], 'group' => $setting['group'], 'label' => $setting['label'],
                'input_type' => $setting['input_type'], 'position' => $setting['position'],
            ]);
        }
    }
}
