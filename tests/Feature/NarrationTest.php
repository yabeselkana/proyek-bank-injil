<?php

namespace Tests\Feature;

use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NarrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_hero_audio_uses_dashboard_content_and_requires_a_user_click(): void
    {
        Section::create(['key' => 'hero-narration', 'title' => 'Dengarkan kisah kami', 'body' => '<p>Selamat datang di rumah pelayanan.</p>', 'audio_path' => 'audio/pengantar.mp3']);
        $this->get('/')->assertOk()->assertSee('Dengarkan kisah kami')->assertSee('/storage/audio/pengantar.mp3', false)->assertSee('Selamat datang di rumah pelayanan.')->assertSee('data-narration-start', false)->assertDontSee(' autoplay', false);
    }
}
