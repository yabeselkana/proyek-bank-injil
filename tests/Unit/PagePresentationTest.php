<?php

namespace Tests\Unit;

use App\Support\PagePresentation;
use App\Support\SafeHtml;
use DOMDocument;
use PHPUnit\Framework\TestCase;

class PagePresentationTest extends TestCase
{
    public function test_the_original_intro_is_shown_once_and_all_other_content_is_retained(): void
    {
        $html = '<div><p>Catatan redaksi</p><section><div><div>KURSUS</div><h2>Belajar<br>Bersama</h2><p>Deskripsi terbaru.</p><a href="#formulir">Daftar</a></div></section><section><div><div>PROGRAM</div><h2>Pilihan terbaru</h2><div><div><h3>Pribadi</h3><p>Bersama mentor.</p></div><div><h3>Komunitas</h3><p>Di kotamu.</p></div></div></div></section><p>Catatan tambahan admin</p></div>';

        $page = PagePresentation::make($html);

        $this->assertStringContainsString('<h1>Belajar<br>Bersama</h1>', $page['hero']);
        $this->assertStringContainsString('Deskripsi terbaru.', $page['hero']);
        $this->assertStringNotContainsString('Deskripsi terbaru.', $page['body']);
        $this->assertStringContainsString('Catatan redaksi', $page['body']);
        $this->assertStringContainsString('Catatan tambahan admin', $page['body']);
        $this->assertStringContainsString('Bersama mentor.', $page['body']);
        $this->assertStringContainsString('Di kotamu.', $page['body']);
        $this->assertSame('Pilihan terbaru', $page['navigation'][0]['title']);
        $this->assertStringContainsString('id="'.$page['navigation'][0]['id'].'"', $page['body']);
        $this->assertSame(['Pribadi', 'Komunitas'], $page['preview']);
    }

    public function test_freeform_admin_content_has_a_safe_fallback_without_losing_text(): void
    {
        $page = PagePresentation::make('<h2>Konten baru</h2><p onclick="evil()">Diubah admin</p><script>evil()</script>');

        $this->assertNull($page['hero']);
        $this->assertSame([], $page['navigation']);
        $this->assertStringContainsString('Diubah admin', $page['body']);
        $this->assertStringNotContainsString('onclick', $page['body']);
        $this->assertStringNotContainsString('<script', $page['body']);
    }

    public function test_all_imported_pages_keep_their_complete_text_when_presented(): void
    {
        $pages = json_decode(file_get_contents(__DIR__.'/../../migration-source/pages-1.json'), true);
        foreach ($pages as $source) {
            if (! in_array($source['slug'], ['kpbi', 'pipa', 'abim', 'about', 'support'])) {
                continue;
            }
            $safe = SafeHtml::clean($source['content']['rendered']);
            $page = PagePresentation::make($safe);
            $this->assertNotNull($page['hero'], $source['slug']);
            $this->assertSame($this->words($safe), $this->words($page['hero'].$page['body']), $source['slug']);
        }
    }

    private function words(string $html): array
    {
        $document = new DOMDocument;
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div>'.$html.'</div>');
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $text = preg_replace('/\s+/u', ' ', $document->textContent);
        $words = explode(' ', trim($text));
        sort($words);

        return $words;
    }
}
