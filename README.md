# Proyek BANK Injil

Laravel 13 + Filament 5, dengan Three.js dan GSAP. PHP 8.3.30, Node 24 dan SQLite lokal.

Hero layar penuh memakai partikel Three.js biru–emas dan interaksi klik untuk mendengarkan narasi, dengan inspirasi niceunderground.xyz. Navigasi modular, tipografi besar dan panel di bagian bawah mengikuti arah visual TTM Supply. Pilihan KPBI/PIPA/ABIM mengubah sorotan dan tautan program. Di **Bagian Website**, `visual-hero` mengatur headline dua baris dan `visual-marquee` mengatur teks berjalan. Gunakan Enter pada judul `visual-hero` untuk memisahkan baris.

## Hero dan narasi suara

Klik area hero atau **Mulai mendengarkan** untuk memutar pengantar Bahasa Indonesia berdurasi sekitar 62 detik. Audio tidak berjalan otomatis. Pemutar menyediakan jeda/lanjutkan, posisi waktu, volume, hentikan dan transkrip. Audio dijeda ketika tab disembunyikan, dan berhenti saat meninggalkan halaman. Partikel bereaksi terhadap suara; tersedia fallback visual dan dukungan reduced motion.

Di admin **Bagian Website**, buka kode `hero-narration` untuk mengubah judul pemutar, label tombol, deskripsi, transkrip dan mengunggah berkas audio pengganti (MP3, M4A atau WAV; maksimal 15 MB). Kosongkan audio pengganti untuk menggunakan rekaman bawaan. Setelah mengubah naskah, unggah rekaman yang sesuai; perubahan teks tidak otomatis membuat rekaman baru. Teks berjalan tersinkron tersedia untuk rekaman bawaan.

Berkas bawaan: `public/audio/bank-injil-intro.mp3`, dengan suara sintetis Indonesia generik `id-ID-ArdiNeural`. Naskah sumber berada di `resources/audio/narration-id.txt`. Berkas lokal disajikan langsung kepada pengunjung dan tidak memerlukan layanan TTS saat diputar. Untuk menghasilkan ulang rekaman saat pengembangan:

```powershell
python -m pip install --target .runtime/tts-packages edge-tts
python scripts/generate-narration.py
npm.cmd run test:audio
```

Pembuatan ulang menggunakan layanan TTS daring melalui pustaka edge-tts. Naskah dan audio admin tetap dikelola sebagai pasangan agar transkrip sesuai rekaman.

## Menjalankan aplikasi

```powershell
.\start.ps1
```

- Website: http://127.0.0.1:8000
- Admin: http://127.0.0.1:8000/admin
- Peserta: http://127.0.0.1:8000/masuk
- Akun dan kata sandi pratinjau: `.runtime/local-access.md`.

Script memakai PHP 8.3 Laragon, mengaktifkan ZIP untuk proses proyek dan memperbaiki direktori temporer tanpa mengubah php.ini global. Bila lokasi PHP berbeda, sesuaikan `scripts/runtime.ps1`. PHP 8.1 bawaan terminal tidak didukung.

## Mengelola website

| Menu admin | Kegunaan |
| --- | --- |
| Bagian Website | Logo, judul/deskripsi beranda, ayat, tiga pilar, dukungan, judul blog, kontak dan media sosial. Pertahankan kode bagian. |
| Halaman | Isi lengkap Tentang, KPBI, PIPA, ABIM, Dukungan dan halaman tambahan. Slug menjadi alamat halaman. Beranda/blog memakai Bagian Website. |
| Artikel & Blog | Artikel, penulis, kategori, gambar, ringkasan, tanggal dan status terbit. Draft dan artikel masa depan tidak tampil publik. |
| Pustaka Media | Unggah gambar (maksimal 8 MB), kemudian pilih di artikel/bagian website. |
| Kesaksian | Nama, keterangan, kutipan dan status terbit. |
| Jadwal Pertemuan | Jadwal rutin/tanggal spesifik, URL Zoom/siaran, kelas, publik/privat dan status terbit. Waktu menggunakan WIB. |
| Kelas KPBI | Buat kelas lalu terbitkan. |
| Materi & Video | Isi materi, URL video, PDF privat (maksimal 20 MB), kelas dan status terbit. |
| Peserta & Akses Kelas | Buat akun (kata sandi minimal 12 karakter) dan berikan akses kelas. Kosongkan kata sandi saat edit untuk mempertahankannya. |
| Pesan & Pendaftaran | Pendaftaran KPBI, pertanyaan ABIM, relawan dan pesan kontak. Tandai setelah ditindaklanjuti. |

Peserta hanya melihat kelas terdaftar, materi, video, PDF dan jadwal pertemuan. Tidak ada tugas, kuis, progres belajar atau sertifikat. Akun dibuat admin; bantuan akun melalui fasilitator. Unduhan PDF memeriksa login, publikasi materi dan akses kelas.

Kelas orientasi lokal memakai pengantar KPBI dari website lama. Modul dan video kelas sebenarnya perlu ditambahkan oleh fasilitator; tidak ada materi pembelajaran yang dibuat-buat.

## Arsip dan impor

`migration-source/` menyimpan 7 halaman publik, 4 artikel lengkap, 35 media dengan seluruh berkas, kategori, logo asli dan HTML beranda. Data privat WordPress, peserta, kata sandi dan konfigurasi hosting tidak tersedia melalui ekspor publik.

```powershell
.\php.ps1 artisan content:import
```

Impor biasa tidak menggandakan data atau menimpa edit admin. `content:import --refresh` menimpa halaman/artikel hasil impor dari arsip asli; cadangkan perubahan sebelum memakainya. Skrip/CSS WordPress dibuang, media dipetakan lokal dan konten panjang dipertahankan. URL artikel lama `/{slug}` dialihkan permanen ke `/blog/{slug}`.

## Pengembangan

```powershell
npm.cmd install
npm.cmd run build
.\php.ps1 artisan test
```

Persiapan instalasi baru setelah dependensi tersedia:

```powershell
.\php.ps1 artisan key:generate
.\php.ps1 artisan migrate
.\php.ps1 artisan storage:link
.\php.ps1 artisan content:import
.\php.ps1 artisan site:setup-local
```

Jangan menjalankan `key:generate` pada produksi yang sudah memiliki kunci. `site:setup-local` hanya untuk APP_ENV=local, membuat akun jika belum ada tanpa mereset kata sandi yang sudah ada. Simpan `.runtime/local-access.md` untuk akses awal.

Pengujian meliputi impor berulang, bagian akhir konten, pencarian/publikasi blog, tautan lama, halaman baru, pembuatan artikel melalui admin, semua layar admin, sanitasi HTML, peran, login/logout, akses kelas, PDF privat dan formulir.

Three.js hanya dimuat pada beranda, dengan fallback CSS, batas pixel ratio, rendering berhenti saat tidak terlihat dan dukungan reduced motion. Tekstur bumi `public/images/earth-blue-marble.jpg` memakai [NASA Blue Marble: Next Generation, topography and bathymetry, Juni 2004](https://science.nasa.gov/earth/earth-observatory/blue-marble-next-generation/base-topography-bathymetry/) (5400×2700; Reto Stöckli, NASA Earth Observatory). Cahaya hero dan arah pencahayaan permukaan bumi berasal dari titik tengah halaman Injil yang sama, dihitung ulang saat ukuran layar berubah. Logo/media pelayanan berasal dari pengguna dan arsip website lama.

## Animasi halaman

`resources/js/motion-experience.js` mengatur GSAP ScrollTrigger dan Flip: masuk bertahap, kartu orbital dengan parallax, label bergulir, objek cahaya berputar, rasio kartu 4:5/1:1/16:9, indikator program, manifesto per kata, pratinjau galeri saat scroll/hover/fokus, marquee, daftar panggilan dan footer berlapis. Hero Three.js dan narasi tetap tersedia. Pergerakan ambient berhenti di luar viewport atau tab tersembunyi; `prefers-reduced-motion` menonaktifkan animasi. Scroll browser, tombol dan anchor tetap berfungsi biasa.

Studi referensi serta pemetaan geraknya ada di `docs/superpowers/plans/2026-11-26-ttm-motion.md`. Gerakan dibuat ulang untuk konten BANK Injil; bukan kode, video template, atau artwork TTM. Dashboard **Bagian halaman → motion-audience** mengatur judul, deskripsi, daftar panggilan (satu paragraf per item), dan tombolnya. Judul galeri menggunakan `visual-statement`; kartu menggunakan konten KPBI/PIPA/ABIM. Seeder baru hanya menambah bagian yang belum ada.

## Publikasi produksi

Aplikasi berjalan lokal dan belum mengganti proyekbankinjil.com. Laravel membutuhkan hosting PHP; build ini tidak dapat dijalankan pada hosting Sites statis/Worker. Gunakan PHP 8.3+ dengan ZIP, Intl, Mbstring, DOM, PDO dan ekstensi Laravel standar. Arahkan document root ke `public/`. Instal `composer install --no-dev --optimize-autoloader`, bangun aset, siapkan .env/database, migrasi dan storage:link.

Gunakan APP_ENV=production, APP_DEBUG=false, HTTPS dan SESSION_SECURE_COOKIE=true. Hapus/ganti akun pratinjau, buat admin produksi, cadangkan database dan storage/app. Jangan jadikan folder proyek, migration-source, .runtime atau .env sebagai document root publik. SQLite dapat diganti MySQL melalui .env.

Jadwal dan URL pertemuan berasal dari website lama dan perlu dikonfirmasi tim sebelum publikasi. Formulir tersimpan di dashboard; email/WhatsApp otomatis dan payment gateway belum dikonfigurasi. Tidak ada transaksi pembayaran otomatis. Sesuaikan batas upload PHP bila membutuhkan dokumen besar.
