<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Database\Seeders\ContentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ContentSeeder::class);
    }

    public function test_guests_are_redirected_and_an_admin_can_log_in(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::factory()->create(['email' => 'editor@example.com', 'password' => Hash::make('secret-password')]);
        $this->post('/admin/login', ['email' => 'editor@example.com', 'password' => 'secret-password'])
            ->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk()->assertSee('Editorial desk');
    }

    public function test_authenticated_admin_can_create_an_article_and_place_it_on_the_homepage(): void
    {
        $user = User::factory()->create();
        $category = Category::firstOrFail();

        $response = $this->actingAs($user)->post('/admin/articles', [
            'title' => 'A test story from the newsroom',
            'slug' => 'a-test-story-from-the-newsroom',
            'category_id' => $category->id,
            'dek' => 'Short standfirst for the new story.',
            'body_html' => '<p>Hello <strong>world</strong>.</p><script>alert(1)</script>',
            'author_name' => 'Test Editor',
            'display_type' => 'Analysis',
            'layout' => 'standard',
            'status' => 'published',
            'show_in_stories' => '1',
            'story_position' => 9,
        ]);
        $article = Article::where('slug', 'a-test-story-from-the-newsroom')->firstOrFail();
        $response->assertRedirect(route('admin.articles.edit', $article));

        $this->assertSame('<p>Hello <strong>world</strong>.</p>', $article->body_html);
        $this->getJson('/api/articles/a-test-story-from-the-newsroom')->assertOk()->assertJsonPath('article.title', 'A test story from the newsroom');
        $this->getJson('/api/home')->assertJsonFragment(['title' => 'A test story from the newsroom']);
    }

    public function test_admin_pages_and_other_content_types_are_manageable(): void
    {
        $user = User::factory()->create();

        foreach (['/admin/articles', '/admin/articles/create', '/admin/categories', '/admin/media', '/admin/pages', '/admin/pages/1/edit', '/admin/events', '/admin/magazines', '/admin/settings', '/admin/subscribers'] as $url) {
            $this->actingAs($user)->get($url)->assertOk();
        }

        $this->actingAs($user)->post('/admin/categories', [
            'name' => 'Technology', 'slug' => 'technology', 'color_key' => 'enterprise', 'position' => 10, 'is_active' => '1',
        ])->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['slug' => 'technology']);

        $this->actingAs($user)->put('/admin/pages/1', [
            'title' => 'About our work', 'slug' => 'about', 'excerpt' => 'Updated excerpt', 'body_html' => '<p>Updated About copy.</p>',
            'status' => 'published',
        ])->assertRedirect();
        $this->assertDatabaseHas('pages', ['slug' => 'about', 'excerpt' => 'Updated excerpt']);
    }
}
