<?php

namespace App\Console\Commands;

use App\Models\{User, Course, Lesson};
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SetupLocal extends Command
{
    protected $signature = 'site:setup-local';
    protected $description = 'Buat akun pratinjau lokal dan kelas orientasi';

    public function handle(): int
    {
        if (!app()->environment('local')) { $this->error('Hanya untuk lingkungan local.'); return self::FAILURE; }
        $access = "# Akses pratinjau lokal BANK Injil\n\nWebsite: http://127.0.0.1:8000\nAdmin: http://127.0.0.1:8000/admin\nPeserta: http://127.0.0.1:8000/masuk\n\n";
        foreach ([['admin@bankinjil.test', 'Admin BANK Injil', true], ['peserta@bankinjil.test', 'Peserta KPBI', false]] as [$email, $name, $admin]) {
            $user = User::where('email', $email)->first();
            if (!$user) {
                $password = Str::password(18, symbols: false);
                $user = User::create(['email' => $email, 'name' => $name, 'is_admin' => $admin, 'password' => $password]);
                $access .= "## {$name}\nEmail: {$email}\nKata sandi: {$password}\n\n";
            }
            if (!$admin) $participant = $user;
        }
        $course = Course::firstOrCreate(['slug' => 'kpbi-1a'], ['title' => 'KPBI 1A · Mengenal Injil Kerajaan', 'description' => 'Ruang orientasi untuk mengenal KPBI. Fasilitator dapat menambahkan modul dan video melalui dashboard.', 'is_published' => true]);
        Lesson::firstOrCreate(['course_id' => $course->id, 'title' => 'Selamat datang di KPBI'], ['body' => '<h2>Belajar dengan Kristus. Diperlengkapi. Diutus.</h2><p>KPBI adalah ruang belajar dan pembentukan bagi setiap orang yang ingin hidup di bawah pemerintahan Kristus — bukan hanya tahu tentang Injil, tetapi mengalami dan melakukannya.</p><p>Di sini setiap peserta dibimbing oleh Instruktur, Mentor, dan Tutor yang hidupnya berakar dalam Injil dan melayani dengan teladan Kristus.</p><blockquote>Belajarlah kepada-Ku, karena Aku lemah lembut dan rendah hati. — Matius 11:29</blockquote><p>Hubungi fasilitator untuk informasi kelas berikutnya. Materi ini merupakan pengantar dari halaman KPBI; modul pembelajaran dapat ditambahkan oleh tim.</p>', 'is_published' => true]);
        $participant->courses()->syncWithoutDetaching([$course->id]);
        $file = base_path('.runtime/local-access.md');
        if (!is_file($file)) file_put_contents($file, $access."Akun ini hanya untuk pratinjau lokal. Ganti/hapus sebelum produksi.\n");
        $this->info('Pratinjau lokal siap. Akses akun tersimpan di .runtime/local-access.md');
        return self::SUCCESS;
    }
}
