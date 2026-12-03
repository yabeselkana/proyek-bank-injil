@extends('layouts.site')
@section('title', 'Jadwal Pertemuan')
@section('content')
<x-page-intro title="Temukan waktu untuk bertumbuh bersama." eyebrow="BERTEMU. BERSEKUTU. BERTUMBUH." description="Pertemuan dan siaran Proyek BANK Injil. Semua jadwal ditampilkan dalam Waktu Indonesia Barat (WIB)." label="Jadwal Pertemuan" art="schedule" code="JUMPA." number="02">
    <a class="button gold-button" href="#pertemuan">Lihat jadwal <span aria-hidden="true">↓</span></a>
    <span class="timezone-note"><span aria-hidden="true">◷</span> WIB · UTC+7</span>
</x-page-intro>
<section class="section schedule-section" id="pertemuan">
    <div class="container">
        <div class="collection-heading"><div><span class="eyebrow">RUANG UNTUK BERSEKUTU</span><h2>Mari berjumpa.</h2></div><span class="collection-count">{{ $events->count() }} pertemuan</span></div>
        <div class="schedule-grid">@forelse($events as $event)<x-event-card :event="$event"/>@empty<div class="empty-state"><x-pbi-icon name="calendar"/><h2>Jadwal akan segera hadir.</h2><p>Hubungi tim untuk informasi pertemuan berikutnya.</p></div>@endforelse</div>
    </div>
</section>
@endsection
