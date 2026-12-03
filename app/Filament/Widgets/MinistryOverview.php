<?php

namespace App\Filament\Widgets;

use App\Models\{Post, Course, User, Submission};
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class MinistryOverview extends StatsOverviewWidget
{
    protected int | array | null $columns = ['md' => 2, 'xl' => 2, '2xl' => 4];
    protected function getStats(): array
    {
        return [Stat::make('Artikel terbit', Post::visible()->count())->description('Kabar & renungan')->color('warning'), Stat::make('Peserta', User::where('is_admin', false)->count())->description('Akun portal KPBI')->color('info'), Stat::make('Kelas aktif', Course::published()->count())->description('Materi dan pertemuan'), Stat::make('Pesan baru', Submission::where('is_read', false)->count())->description('Belum ditindaklanjuti')->color('warning')];
    }
}
