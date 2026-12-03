<?php

namespace Tests\Feature;

use App\Filament\Resources\PostResource\Pages\ManagePost;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_every_management_screen(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        foreach (['', '/pages', '/posts', '/sections', '/media', '/testimonials', '/courses', '/lessons', '/events', '/users', '/participant-groups', '/submissions'] as $path) {
            $this->get('/admin'.$path)->assertOk();
        }
    }

    public function test_public_pages_render_imported_content(): void
    {
        $this->artisan('content:import')->assertSuccessful();
        foreach (['/', '/about', '/kpbi', '/pipa', '/abim', '/support', '/blog', '/jadwal', '/masuk'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->get('/kpbi')->assertSee('Belajar Dengan Kristus', false)->assertSee('Sistem Penyimpanan')->assertSee('Wawancara');
    }

    public function test_admin_can_create_and_publish_an_article(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Filament::setCurrentPanel(Filament::getPanel('admin'));
        Livewire::test(ManagePost::class)->callAction('create', data: ['title' => 'Kabar pelayanan baru', 'slug' => 'kabar-pelayanan-baru', 'author' => 'Tim BANK Injil', 'category' => 'Kabar', 'body' => '<p>Berita pelayanan.</p>', 'published_at' => now()->subMinute()->toDateTimeString(), 'is_published' => true])->assertHasNoActionErrors();
        $this->assertDatabaseHas('posts', ['slug' => 'kabar-pelayanan-baru', 'is_published' => true]);
        $this->get('/blog/kabar-pelayanan-baru')->assertOk()->assertSee('Berita pelayanan.');
    }
}
