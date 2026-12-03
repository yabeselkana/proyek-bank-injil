<?php

namespace Database\Seeders;

use App\Models\ParticipantGroup;
use Illuminate\Database\Seeder;

class ParticipantGroupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ParticipantGroup::firstOrCreate(['name' => 'Contoh Kelompok KPBI'], [
            'description' => 'Kelompok contoh. Admin dapat mengganti nama dan menentukan anggotanya.',
        ]);
    }
}
