@extends('layouts.site')
@section('title', $page->title)
@section('description', $page->excerpt ?: $page->title)
@section('content')
@php
    $section = $sections->get($page->slug);
    $program = in_array($page->slug, ['kpbi', 'pipa', 'abim']);
    $art = $program ? $page->slug : 'about';
    $code = $program ? strtoupper($page->slug).'.' : 'INJIL.';
    $intro = $program ? \Illuminate\Support\Str::limit(trim(strip_tags($section?->body ?? $page->excerpt ?? '')), 230) : $section?->description;
    $number = match ($page->slug) { 'pipa' => '02', 'abim' => '03', default => '01' };
    $presentation = in_array($page->slug, ['kpbi', 'pipa', 'abim', 'about', 'support']) ? \App\Support\PagePresentation::make($page->body) : null;
@endphp
@if($presentation && $presentation['hero'])
    @include('partials.content-page', ['presentation' => $presentation])
@else
<x-page-intro :title="$page->title" :eyebrow="$section?->eyebrow ?? 'PROYEK BANK INJIL'" :description="$intro" :label="$program ? strtoupper($page->slug) : $page->title" :art="$art" :code="$code" :number="$number">
    @if($page->slug === 'kpbi')
        <a class="button gold-button" href="#formulir">Daftar KPBI <span aria-hidden="true">↗</span></a>
        <a class="button outline-button" href="{{ route('login') }}">Ruang peserta <span aria-hidden="true">→</span></a>
    @elseif(in_array($page->slug, ['pipa', 'abim']))
        <a class="button gold-button" href="{{ route('schedule') }}">Jadwal pertemuan <span aria-hidden="true">↗</span></a>
        <a class="button outline-button" href="#formulir">{{ $page->slug === 'abim' ? 'Kirim pertanyaan' : 'Hubungi tim' }}</a>
    @elseif($page->slug === 'support')
        <a class="button gold-button" href="#formulir">Ambil bagian <span aria-hidden="true">↗</span></a>
        <a class="button outline-button" href="#isi">Kenali pelayanan</a>
    @else
        <a class="button gold-button" href="#isi">Kenali lebih dekat <span aria-hidden="true">↓</span></a>
    @endif
    <x-slot:bottom>
        <div class="program-directory" aria-label="Program pelayanan">
            @foreach(['kpbi' => 'Belajar', 'pipa' => 'Bersekutu', 'abim' => 'Menemukan jawaban'] as $slug => $caption)
                <a href="{{ route('page', $slug) }}" @if($page->slug === $slug) aria-current="page" @endif><span class="directory-number">0{{ $loop->iteration }}</span><strong>{{ strtoupper($slug) }}</strong><span>{{ $caption }}</span><span aria-hidden="true">↗</span></a>
            @endforeach
        </div>
    </x-slot:bottom>
</x-page-intro>
<section class="inner-content-section" id="isi">
    <div class="container document-layout">
        <aside class="document-sidebar">
            <span class="eyebrow">JELAJAHI HALAMAN</span>
            <details class="outline-disclosure" open><summary>Isi halaman <span aria-hidden="true">+</span></summary><nav data-content-nav aria-label="Isi halaman"><a href="#isi">Tentang {{ $program ? strtoupper($page->slug) : 'pelayanan' }}</a></nav></details>
            <a class="sidebar-contact" href="#formulir"><x-pbi-icon name="people"/><span>Mari terhubung<small>Tim kami siap mendengarkan.</small></span><span aria-hidden="true">↗</span></a>
        </aside>
        <article class="prose imported-content modern-document" data-content-outline>{!! \App\Support\SafeHtml::display($page->body) !!}</article>
    </div>
</section>
@endif
<div class="container inner-form-wrap"><x-contact-form :type="match($page->slug) {'kpbi' => 'registration', 'abim' => 'question', 'support' => 'volunteer', default => 'contact'}" :title="match($page->slug) {'kpbi' => 'Mulai perjalananmu bersama Kristus.', 'abim' => 'Pertanyaanmu penting.', 'support' => 'Ambil bagian dalam pelayanan.', default => 'Mari terhubung.'}"/></div>
@endsection
