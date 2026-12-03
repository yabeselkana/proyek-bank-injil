# Proyek BANK Injil

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- Pengunjung berbahasa Indonesia yang ingin mengenal pelayanan, membaca renungan, melihat jadwal, dan menghubungi tim.
- Calon peserta KPBI yang ingin mengetahui bentuk kursus dan mendaftar.
- Peserta KPBI yang masuk ke akun mereka untuk mengakses materi.
- Admin yang mengelola isi website dan data pendaftaran melalui dashboard.

## Product Purpose

Website Proyek BANK Injil mengenalkan Injil Kerajaan Allah melalui tiga pelayanan: KPBI (Kursus Proyek BANK Injil), PIPA (Pertemuan Ibadah Para Abdi), dan ABIM (Anda Bertanya, Injil Menjawab). Pengunjung perlu memahami perbedaan pelayanan, menemukan informasi yang relevan, dan mengetahui langkah untuk berpartisipasi.

## Operating Context

Proyek ini mengganti website lama di https://proyekbankinjil.com/ dengan aplikasi Laravel. Aplikasi lokal berjalan di http://127.0.0.1:8000/. Konten lama diarsipkan dalam `migration-source/`; konten yang tampil dibaca dari database dan dapat diubah admin.

## Capabilities and Constraints

- Laravel, Blade, Filament, Vite, GSAP, dan Three.js sudah digunakan. Pertahankan stack yang ada.
- Admin mengelola halaman, bagian website, blog, gambar, jadwal, materi kursus, dan kiriman formulir.
- Akun peserta KPBI terpisah dari peran admin.
- Jangan menambahkan tugas, kuis, progres belajar, atau sertifikat.
- Formulir KPBI saat ini mengirim permohonan pendaftaran untuk ditindaklanjuti tim; belum menjamin tempat atau mengonfirmasi reservasi kursi.
- Jadwal, tanggal acara, kapasitas, biaya, dan ketersediaan kursi harus berasal dari data yang benar. Jangan mengarang angka atau menyatakan kursi sudah dipesan jika sistem hanya menerima permohonan.
- Konten dan perubahan admin harus dipertahankan saat desain diperbarui.

## Brand Commitments

- Nama dan logo asli Proyek BANK Injil digunakan sebagai identitas.
- Pengguna meminta warna biru dan emas serta konsep dunia yang gelap diterangi Injil.
- Bumi interaktif dan sinar yang berasal dari Injil merupakan bagian hero beranda. Jangan menambahkan salib di atas buku.
- Audio diputar hanya melalui tombol audio yang sengaja ditekan, bukan otomatis saat hero diklik.
- Referensi yang diberikan pengguna: ttm.supply, niceunderground.xyz, GSAP, dan Three.js.
- Pengguna meminta desain yang mengikuti isi masing-masing halaman dan tidak terasa seperti template AI.

## Evidence on Hand

- Arsip halaman, artikel, dan media website lama ada di `migration-source/`.
- Logo website ada di `public/images/logo-pbi.png`.
- Foto kegiatan dan pertemuan dari arsip tersedia di `storage/app/public/media/158-WhatsApp-Image-2026-03-20-at-08.39.14.jpeg` dan `159-WhatsApp-Image-2026-03-19-at-20.19.49.jpeg`.
- Dokumentasi kelas daring tersedia di `storage/app/public/media/202-Screenshot-2026-04-08-at-20.58.45.png`.
- Tiga testimoni contoh bawaan disimpan sebagai draf. Jangan memperlakukannya sebagai kesaksian peserta yang telah diverifikasi.

## Product Principles

- Jelaskan program berdasarkan isi dan kegunaannya bagi pengunjung.
- Buat langkah pendaftaran dan tindak lanjut mudah dimengerti.
- Pertahankan pengelolaan konten dari dashboard.
- Utamakan bahan pelayanan asli dan klaim yang dapat dibuktikan.

## Confirmed Impeccable Scope

Pengguna mengonfirmasi bahwa contoh perintah tentang klub buku dimaksudkan untuk menerapkan Impeccable ke KPBI. Perbaiki halaman dan alur pendaftaran KPBI dengan konteks kursus yang ada.
