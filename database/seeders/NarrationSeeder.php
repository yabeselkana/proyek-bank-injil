<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class NarrationSeeder extends Seeder
{
    public function run(): void
    {
        $text = file_get_contents(resource_path('audio/narration-id.txt'));
        $body = collect(preg_split('/\R\s*\R/', trim($text)))->map(fn ($paragraph) => '<p>'.e($paragraph).'</p>')->implode('');
        Section::firstOrCreate(['key' => 'hero-narration'], ['title' => 'Dengarkan kisah kami', 'eyebrow' => 'KLIK. DENGARKAN. TEMUKAN TERANG.', 'description' => 'Kenali Proyek BANK Injil melalui sebuah cerita singkat.', 'button_label' => 'Mulai mendengarkan', 'body' => $body]);
    }
}
