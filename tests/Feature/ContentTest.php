<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Post;
use App\Models\Testimonial;
use App\Support\SafeHtml;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_wordpress_import_is_complete_and_repeatable_without_overwriting_edits(): void
    {
        $this->artisan('content:import')->assertSuccessful();
        $this->assertDatabaseCount('pages', 7);
        $this->assertDatabaseCount('posts', 4);
        $this->assertDatabaseCount('media', 35);
        Page::where('slug', 'about')->update(['title' => 'Tentang pelayanan kami']);
        $this->artisan('content:import')->assertSuccessful();
        $this->assertDatabaseCount('posts', 4);
        $this->assertDatabaseHas('pages', ['slug' => 'about', 'title' => 'Tentang pelayanan kami']);
    }

    public function test_only_published_articles_are_public_and_searchable(): void
    {
        Post::create(['title' => 'Terang kasih', 'slug' => 'terang-kasih', 'body' => '<p>Kabar baik</p>', 'is_published' => true, 'published_at' => now()->subDay()]);
        Post::create(['title' => 'Draft rahasia', 'slug' => 'draft', 'is_published' => false]);
        Post::create(['title' => 'Akan datang', 'slug' => 'future', 'is_published' => true, 'published_at' => now()->addDay()]);
        $this->get('/blog')->assertOk()->assertSee('Terang kasih')->assertDontSee('Draft rahasia')->assertDontSee('Akan datang');
        $this->get('/blog/terang-kasih')->assertOk();
        $this->get('/blog/draft')->assertNotFound();
        $this->get('/blog/future')->assertNotFound();
        $this->get('/terang-kasih')->assertRedirect('/blog/terang-kasih');
        $this->get('/blog?q=tidakada')->assertOk()->assertDontSee('Terang kasih');
    }

    public function test_sample_testimonials_stay_in_drafts_until_real_content_is_published(): void
    {
        $this->artisan('content:import')->assertSuccessful();
        $this->assertSame(0, Testimonial::published()->count());
        $this->get('/')->assertOk()->assertDontSee('testimony-section', false);

        Testimonial::create(['name' => 'Peserta yang memberi izin', 'quote' => 'Kesaksian yang sudah diperiksa tim.', 'is_published' => true]);

        $this->get('/')->assertOk()->assertSee('Kesaksian yang sudah diperiksa tim.')->assertDontSee('Pembelajaran yang disiplin membuat saya mengenal Kristus lebih dalam dan siap diutus.');
    }

    public function test_custom_published_pages_are_accessible_and_drafts_are_hidden(): void
    {
        Page::create(['title' => 'Pelayanan Kota', 'slug' => 'pelayanan-kota', 'body' => '<p>Pelayanan bersama</p>', 'is_published' => true]);
        Page::create(['title' => 'Belum terbit', 'slug' => 'belum-terbit', 'is_published' => false]);
        $this->get('/pelayanan-kota')->assertOk()->assertSee('Pelayanan bersama');
        $this->get('/belum-terbit')->assertNotFound();
    }

    public function test_active_imported_html_is_removed_but_article_text_is_retained(): void
    {
        $safe = SafeHtml::clean('<p onclick="evil()">Firman <strong>hidup</strong></p><script>evil()</script><a href="javascript:evil()">klik</a><iframe src="https://evil.test"></iframe>');
        $this->assertStringContainsString('Firman', $safe);
        $this->assertStringContainsString('<strong>hidup</strong>', $safe);
        $this->assertStringNotContainsString('<script', $safe);
        $this->assertStringNotContainsString('onclick', $safe);
        $this->assertStringNotContainsString('javascript:', $safe);
        $this->assertStringNotContainsString('<iframe', $safe);
    }
}
