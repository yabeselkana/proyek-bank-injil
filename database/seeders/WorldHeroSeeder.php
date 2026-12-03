<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class WorldHeroSeeder extends Seeder
{
    public function run(): void
    {
        Section::firstOrCreate(['key' => 'hero-world'], [
            'title' => 'Terang Injil bagi dunia.',
            'eyebrow' => 'INJIL. ROH. KERAJAAN.',
            'description' => 'Di tengah dunia yang gelap, Injil Kristus membawa terang. Mengenal Dia, menghidupi firman-Nya, dan meneruskan terang itu kepada sesama.',
            'button_label' => 'INJIL',
        ]);
    }
}
