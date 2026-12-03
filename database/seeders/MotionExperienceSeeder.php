<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class MotionExperienceSeeder extends Seeder
{
    public function run(): void
    {
        Section::firstOrCreate(['key' => 'motion-audience'], [
            'eyebrow' => 'SATU INJIL. BAGI SEMUA.',
            'title' => 'Terang untuk setiap panggilan.',
            'description' => 'Di mana pun kita ditempatkan, Injil menuntun kita untuk menjadi berkat.',
            'body' => '<p>Pelajar</p><p>Mahasiswa</p><p>Orang tua</p><p>Pekerja</p><p>Pelayan Tuhan</p><p>Pemimpin</p><p>Komunitas</p><p>Anda.</p>',
            'button_label' => 'Temukan perjalananmu',
            'button_url' => '/kpbi',
        ]);
    }
}
