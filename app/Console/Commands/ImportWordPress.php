<?php

namespace App\Console\Commands;

use App\Models\Event;
use App\Models\Media;
use App\Models\Page;
use App\Models\Post;
use App\Models\Section;
use App\Models\Testimonial;
use App\Support\SafeHtml;
use Database\Seeders\MotionExperienceSeeder;
use Database\Seeders\NarrationSeeder;
use Database\Seeders\VisualRefreshSeeder;
use Database\Seeders\WorldHeroSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImportWordPress extends Command
{
    protected $signature = 'content:import {--refresh : Timpa konten hasil impor dengan arsip asli}';

    protected $description = 'Import arsip WordPress tanpa menimpa perubahan admin';

    public function handle(): int
    {
        $source = base_path('migration-source');
        if (! is_file($source.'/pages-1.json')) {
            $this->error('Arsip migration-source tidak ditemukan.');

            return self::FAILURE;
        }
        $read = fn ($name) => json_decode(ltrim(file_get_contents($source.'/'.$name), "\xEF\xBB\xBF"), true, 512, JSON_THROW_ON_ERROR);
        $paths = $mediaPaths = [];
        foreach ($read('media-manifest.json') as $item) {
            if ($item['status'] !== 'downloaded') {
                continue;
            }
            $path = 'media/'.$item['file'];
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, file_get_contents($source.'/media/'.$item['file']));
            }
            $paths[$item['url']] = '/storage/'.$path;
            $mediaPaths[$item['id']] = $path;
        }
        foreach ($read('media-1.json') as $item) {
            if (! isset($mediaPaths[$item['id']])) {
                continue;
            }
            Media::firstOrCreate(['wordpress_id' => $item['id']], ['title' => html_entity_decode(strip_tags($item['title']['rendered'])), 'path' => $mediaPaths[$item['id']], 'alt' => $item['alt_text'] ?: strip_tags($item['title']['rendered'])]);
            foreach ($item['media_details']['sizes'] ?? [] as $size) {
                $paths[$size['source_url']] = '/storage/'.$mediaPaths[$item['id']];
            }
        }
        $clean = function ($html, $slug = '') use ($paths) {
            $html = strtr($html, $paths);
            $html = str_replace(['https://proyekbankinjil.com/', 'https://proyekbankinjil.com'], ['/', '/'], $html);
            $html = SafeHtml::clean($html);
            $html = preg_replace('~<h1(\s[^>]*)?>~i', '<h2>', $html);
            $html = str_ireplace('</h1>', '</h2>', $html);
            if ($slug) {
                $target = $slug === 'pipa' ? '/jadwal' : '#formulir';
                $html = str_replace('href="#"', 'href="'.$target.'"', $html);
            }

            return $html;
        };
        $titles = ['home' => 'Beranda', 'about' => 'Tentang Proyek BANK Injil', 'kpbi' => 'Kursus Proyek BANK Injil', 'pipa' => 'Pertemuan Ibadah Para Abdi', 'abim' => 'Anda Bertanya, Injil Menjawab', 'support' => 'Dukung Pelayanan', 'blog' => 'Kabar & Renungan'];
        foreach ($read('pages-1.json') as $item) {
            $method = $this->option('refresh') ? 'updateOrCreate' : 'firstOrCreate';
            Page::$method(['slug' => $item['slug']], ['wordpress_id' => $item['id'], 'title' => $titles[$item['slug']] ?? strip_tags($item['title']['rendered']), 'body' => $clean($item['content']['rendered'], $item['slug']), 'excerpt' => Str::limit(html_entity_decode(strip_tags($item['excerpt']['rendered'])), 220), 'is_published' => true]);
        }
        foreach ($read('posts-1.json') as $item) {
            Post::$method(['slug' => $item['slug']], ['wordpress_id' => $item['id'], 'title' => html_entity_decode(strip_tags($item['title']['rendered'])), 'body' => $clean($item['content']['rendered']), 'excerpt' => Str::limit(html_entity_decode(strip_tags($item['excerpt']['rendered'])), 220), 'image' => $mediaPaths[$item['featured_media']] ?? null, 'author' => $item['author'] === 4 ? 'Kristian Nawang' : 'Onekhesi Zega', 'is_published' => true, 'published_at' => $item['date']]);
        }
        foreach (require database_path('seeders/site-content.php') as $key => $data) {
            Section::firstOrCreate(['key' => $key], $data);
        }
        (new VisualRefreshSeeder)->run();
        (new NarrationSeeder)->run();
        (new MotionExperienceSeeder)->run();
        (new WorldHeroSeeder)->run();
        foreach ([
            ['name' => 'Maria', 'role' => 'Peserta KPBI 1B', 'quote' => 'Pembelajaran yang disiplin membuat saya mengenal Kristus lebih dalam dan siap diutus.'],
            ['name' => 'Daniel', 'role' => 'Alumnus KPBI', 'quote' => 'Atmosfer pujian dan doa pengutusan membuat keluarga kami kembali menyala.'],
            ['name' => 'Ruth', 'role' => 'Pengajar', 'quote' => 'Isu-isu berat dijelaskan dengan terang Injil sehingga saya berani bersuara.'],
        ] as $data) {
            Testimonial::firstOrCreate(['name' => $data['name']], $data + ['is_published' => false]);
        }
        foreach ([
            ['title' => 'Pertemuan Ibadah Para Abdi', 'type' => 'PIPA', 'schedule_label' => 'Minggu, 06.30 WIB', 'join_url' => 'https://us02web.zoom.us/j/81725975986?pwd=eguMIGbw17eE0kEATPCH8AkD1sp3YO.1'],
            ['title' => 'Anda Bertanya, Injil Menjawab', 'type' => 'ABIM', 'schedule_label' => 'Jumat, 19.00 WIB', 'join_url' => 'https://www.youtube.com/@proyekbankinjil/streams'],
            ['title' => 'Seminar Kerajaan Sorga', 'type' => 'Telekonferensi', 'schedule_label' => 'Sabtu, 19.00 WIB', 'join_url' => 'https://us02web.zoom.us/j/81725975986?pwd=eguMIGbw17eE0kEATPCH8AkD1sp3YO.1'],
        ] as $data) {
            Event::firstOrCreate(['title' => $data['title']], $data + ['location' => 'Online', 'is_public' => true, 'is_published' => true]);
        }
        $this->info('Impor selesai: '.Page::count().' halaman, '.Post::count().' artikel, '.Media::count().' media. '.($this->option('refresh') ? 'Konten impor diperbarui dari arsip asli.' : 'Perubahan admin tetap disimpan.'));

        return self::SUCCESS;
    }
}
