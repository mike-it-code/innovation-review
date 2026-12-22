<?php

namespace Tests\Feature;

use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_homepage_returns_the_curated_editorial_collections(): void
    {
        $response = $this->getJson('/api/home');

        $response->assertOk()
            ->assertJsonPath('hero.slug', 'abc-bank-reckoning')
            ->assertJsonPath('hero.is_pdf', false)
            ->assertJsonCount(6, 'stories')
            ->assertJsonCount(4, 'briefing')
            ->assertJsonCount(5, 'editor_picks')
            ->assertJsonPath('archive_pick.slug', 'standard-chartered-staying-the-course')
            ->assertJsonCount(3, 'report_list')
            ->assertJsonCount(4, 'resources_featured')
            ->assertJsonCount(3, 'resources_more')
            ->assertJsonPath('magazine.slug', 'issue-001')
            ->assertJsonCount(4, 'events')
            ->assertJsonPath('about.slug', 'about');
    }

    public function test_special_report_contains_tables_key_figures_and_absolute_media(): void
    {
        $response = $this->getJson('/api/articles/abc-bank-reckoning');

        $response->assertOk()
            ->assertJsonPath('article.slug', 'abc-bank-reckoning')
            ->assertJsonCount(4, 'article.toc')
            ->assertJsonCount(3, 'related');

        $body = $response->json('article.body_html');
        $this->assertStringContainsString('article-keyfigs', $body);
        $this->assertStringContainsString('article-table', $body);
        $this->assertStringContainsString('article-figure', $body);
        $this->assertStringContainsString('/media/', $body);
        $this->assertStringContainsString('http://', $body);
    }

    public function test_pdf_articles_are_served_to_the_frontend_with_a_document_url(): void
    {
        $response = $this->getJson('/api/home');
        $kcb = collect($response->json('stories'))->firstWhere('slug', 'kcb-towering-giant');

        $this->assertTrue($kcb['is_pdf']);
        $this->assertStringContainsString('/media/', $kcb['pdf_url']);
        $this->assertStringContainsString('KCB', $kcb['pdf_url']);
    }

    public function test_search_matches_articles_and_newsletter_signup_is_persisted(): void
    {
        $this->getJson('/api/search?q=insurance')
            ->assertOk()
            ->assertJsonFragment(['title' => 'Digitization and insurance uptake']);

        $this->postJson('/api/newsletter', ['email' => 'reader@example.com'])
            ->assertCreated();
        $this->assertDatabaseHas('newsletter_subscribers', ['email' => 'reader@example.com']);

        $this->postJson('/api/newsletter', ['email' => 'not-an-email'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_about_page_and_event_endpoints_return_published_content(): void
    {
        $this->getJson('/api/pages/about')->assertOk()->assertJsonPath('page.slug', 'about');
        $this->getJson('/api/events/financing-the-next-growth-story')->assertOk()->assertJsonPath('event.format', 'Flagship forum');
        $this->getJson('/api/events/does-not-exist')->assertNotFound();
    }
}
