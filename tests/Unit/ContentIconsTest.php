<?php

namespace Tests\Unit;

use App\Support\ContentIcons;
use App\Support\SafeHtml;
use PHPUnit\Framework\TestCase;

class ContentIconsTest extends TestCase
{
    public function test_gallery_emojis_become_monochrome_icons_without_changing_the_captions(): void
    {
        $html = SafeHtml::display('<p>🙏 Doa bersama ❤️ Kasih 🎵 Pujian 🔥 Semangat</p>');

        $this->assertSame(4, substr_count($html, 'data-content-icon='));
        $this->assertStringContainsString('data-content-icon="hand-raised"', $html);
        $this->assertStringContainsString('data-content-icon="heart"', $html);
        $this->assertStringContainsString('data-content-icon="musical-note"', $html);
        $this->assertStringContainsString('data-content-icon="fire"', $html);
        $this->assertSame('Doa bersama Kasih Pujian Semangat', trim(preg_replace('/\s+/', ' ', strip_tags($html))));
        $this->assertDoesNotMatchRegularExpression('/[🙏❤🎵🔥]/u', $html);
        $this->assertStringContainsString('stroke="currentColor"', $html);
        $this->assertStringContainsString('aria-hidden="true"', $html);
    }

    public function test_display_sanitizes_user_html_before_adding_trusted_svg(): void
    {
        $html = SafeHtml::display('<p onclick="evil()">📍 Pertemuan <a href="/jadwal">Lihat jadwal</a></p><svg onload="evil()"><script>evil()</script></svg>');

        $this->assertStringContainsString('href="/jadwal"', $html);
        $this->assertStringContainsString('Pertemuan', $html);
        $this->assertStringContainsString('data-content-icon="map-pin"', $html);
        $this->assertStringNotContainsString('onclick', $html);
        $this->assertStringNotContainsString('onload', $html);
        $this->assertStringNotContainsString('<script', $html);
    }

    public function test_code_samples_and_copyright_are_preserved_while_new_emoji_are_replaced(): void
    {
        $html = ContentIcons::replace('<pre>❤️ Contoh</pre><code>🔥</code><p>© BANK Injil 🧭 Lokasi 👋🏽 Salam</p>');

        $this->assertStringContainsString('<pre>❤️ Contoh</pre>', $html);
        $this->assertStringContainsString('<code>🔥</code>', $html);
        $this->assertStringContainsString('© BANK Injil', $html);
        $this->assertSame(2, substr_count($html, 'data-content-icon='));
        $this->assertStringNotContainsString('🧭', $html);
        $this->assertStringNotContainsString('👋🏽', $html);
        $this->assertSame(2, substr_count(ContentIcons::replace($html), 'data-content-icon='));
    }
}
