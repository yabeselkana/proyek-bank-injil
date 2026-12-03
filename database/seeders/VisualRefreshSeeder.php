<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class VisualRefreshSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'visual-hero' => ['title' => "DARI GELAP.\nMENUJU TERANG.", 'eyebrow' => 'INJIL YANG HIDUP. KEHIDUPAN YANG BERUBAH.', 'description' => 'Satu terang. Untuk setiap kehidupan.', 'button_label' => 'Temukan perjalananmu', 'button_url' => '/kpbi', 'image' => 'media/158-WhatsApp-Image-2026-03-20-at-08.39.14.jpeg'],
            'visual-statement' => ['title' => 'Iman yang bergerak. Terang yang menjangkau.', 'eyebrow' => 'INILAH PROYEK BANK INJIL', 'description' => 'Dari mendengar menjadi melakukan. Dari percaya menjadi dapat dipercaya. Bersama Kristus, kita belajar menghidupi Injil dalam keseharian.'],
            'visual-marquee' => ['title' => 'BELAJAR. BERTUMBUH. BERCAHAYA.', 'description' => 'INJIL. ROH. KERAJAAN.'],
        ] as $key => $data) Section::firstOrCreate(['key' => $key], $data);
        Section::where('key', 'visual-hero')->whereNull('image')->update(['image' => 'media/158-WhatsApp-Image-2026-03-20-at-08.39.14.jpeg']);
    }
}
