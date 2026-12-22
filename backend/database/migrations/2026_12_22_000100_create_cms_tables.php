<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('color_key', 32)->default('markets');
            $table->unsignedSmallInteger('position')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 32)->default('public');
            $table->string('path');
            $table->string('original_name');
            $table->string('mime_type', 128);
            $table->string('kind', 16)->default('image');
            $table->unsignedBigInteger('size')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();
            $table->timestamps();
            $table->index('kind');
        });

        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('hero_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('pdf_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('dek')->nullable();
            $table->longText('body_html')->nullable();
            $table->string('author_name')->nullable()->default('Innovation Review Desk');
            $table->unsignedSmallInteger('read_time_minutes')->nullable();
            $table->string('display_type', 48)->default('Analysis');
            $table->string('layout', 32)->default('standard');
            $table->string('status', 16)->default('draft');
            $table->timestamp('published_at')->nullable();

            // Homepage placement controls. The editorial team chooses where each story appears.
            $table->boolean('is_main')->default(false);
            $table->boolean('is_briefing')->default(false);
            $table->unsignedSmallInteger('briefing_position')->nullable();
            $table->boolean('show_in_stories')->default(false);
            $table->unsignedSmallInteger('story_position')->nullable();
            $table->boolean('is_editor_pick')->default(false);
            $table->unsignedSmallInteger('editor_position')->nullable();
            $table->boolean('is_archive_pick')->default(false);
            $table->boolean('show_in_reports')->default(false);
            $table->unsignedSmallInteger('report_position')->nullable();
            $table->boolean('show_in_resources')->default(false);
            $table->boolean('resource_featured')->default(false);
            $table->unsignedSmallInteger('resource_position')->nullable();

            $table->timestamps();
            $table->index(['status', 'published_at']);
            $table->index('is_main');
        });

        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hero_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body_html')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->string('status', 16)->default('published');
            $table->timestamps();
        });

        Schema::create('magazines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cover_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->foreignId('pdf_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('volume')->nullable();
            $table->string('issue_number')->nullable();
            $table->unsignedSmallInteger('publication_year')->nullable();
            $table->text('summary')->nullable();
            $table->json('cover_lines')->nullable();
            $table->boolean('is_current')->default(false);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hero_media_id')->nullable()->constrained('media')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('body_html')->nullable();
            $table->string('venue')->nullable();
            $table->string('city')->nullable();
            $table->string('format', 32)->nullable();
            $table->string('registration_url')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->string('status', 16)->default('draft');
            $table->timestamps();
            $table->index(['status', 'starts_at']);
        });

        Schema::create('newsletter_subscribers', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->ipAddress('ip_address')->nullable();
            $table->timestamps();
        });

        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group', 48)->default('general');
            $table->string('label')->nullable();
            $table->string('input_type', 24)->default('text');
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
        Schema::dropIfExists('newsletter_subscribers');
        Schema::dropIfExists('events');
        Schema::dropIfExists('magazines');
        Schema::dropIfExists('pages');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('media');
        Schema::dropIfExists('categories');
    }
};
