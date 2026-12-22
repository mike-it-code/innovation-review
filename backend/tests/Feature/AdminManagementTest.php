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

    public function test_only_super_admins_can_manage_editorial_accounts(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/users')->assertForbidden();
        $this->actingAs($admin)->post('/admin/users', [
            'name' => 'Nope', 'email' => 'nope@example.com', 'role' => 'admin',
            'password' => 'a-long-password-123', 'password_confirmation' => 'a-long-password-123',
        ])->assertForbidden();

        $super = User::factory()->create(['role' => 'super_admin']);
        $this->actingAs($super)->get('/admin/users')->assertOk()->assertSee('Editorial accounts');
        $this->actingAs($super)->post('/admin/users', [
            'name' => 'New Editor', 'email' => 'new.editor@example.com', 'role' => 'admin',
            'password' => 'a-long-password-123', 'password_confirmation' => 'a-long-password-123',
        ])->assertRedirect('/admin/users');

        $created = User::where('email', 'new.editor@example.com')->firstOrFail();
        $this->assertSame('admin', $created->role);
        $this->assertTrue(Hash::check('a-long-password-123', $created->password));

        $this->actingAs($super)->delete(route('admin.users.destroy', $created))->assertRedirect('/admin/users');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
    }

    public function test_a_super_admin_cannot_delete_self_or_demote_themselves(): void
    {
        $super = User::factory()->create(['role' => 'super_admin']);

        $this->actingAs($super)->delete(route('admin.users.destroy', $super))->assertSessionHasErrors('user');
        $this->assertDatabaseHas('users', ['id' => $super->id]);

        $this->actingAs($super)->put(route('admin.users.update', $super), [
            'name' => $super->name, 'email' => $super->email, 'role' => 'admin',
            'password' => '', 'password_confirmation' => '',
        ])->assertSessionHasErrors('role');
        $this->assertSame('super_admin', $super->fresh()->role);
    }

    public function test_a_super_admin_can_update_their_own_name_and_password(): void
    {
        $super = User::factory()->create(['role' => 'super_admin', 'password' => Hash::make('a-long-password-123')]);

        $this->actingAs($super)->get('/admin/account')->assertOk()->assertSee('My account');
        $this->actingAs($super)->put('/admin/account', [
            'name' => 'Owner Name',
            'email' => $super->email,
            'current_password' => 'a-long-password-123',
            'password' => 'new-long-password-456',
            'password_confirmation' => 'new-long-password-456',
        ])->assertSessionHasNoErrors();

        $this->assertSame('Owner Name', $super->fresh()->name);
        $this->assertTrue(Hash::check('new-long-password-456', $super->fresh()->password));
    }
}
