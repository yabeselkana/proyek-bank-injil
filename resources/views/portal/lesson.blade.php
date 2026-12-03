@extends('layouts.site')
@section('title', $lesson->title)
@section('content')
<x-page-intro :title="$lesson->title" :eyebrow="$lesson->course->title" label="Materi KPBI"><a class="button outline-button" href="{{ route('portal') }}">← Kembali ke ruang peserta</a></x-page-intro>
<section class="inner-content-section"><div class="container lesson-reading"><article class="prose modern-document">{!! \App\Support\SafeHtml::display($lesson->body) !!}</article>
    <div class="lesson-resources">
        @if($lesson->video_url)<div class="material-video"><span class="resource-symbol"><x-pbi-icon name="play"/></span><div><span class="eyebrow">TONTON & RENUNGKAN</span><h3>Video pembelajaran</h3><p>Buka video yang disiapkan fasilitator untuk materi ini.</p></div><a class="button gold-button" href="{{ \App\Support\SafeHtml::url($lesson->video_url) }}" target="_blank" rel="noopener noreferrer">Tonton video ↗</a></div>@endif
        @if($lesson->file_path)<div class="material-video"><span class="resource-symbol"><x-pbi-icon name="file"/></span><div><span class="eyebrow">MATERI PENDAMPING</span><h3>Modul pembelajaran</h3><p>Unduh dan baca materi pendamping kelasmu.</p></div><a class="button outline-button" href="{{ route('portal.download', $lesson) }}">Unduh PDF ↓</a></div>@endif
    </div>
</div></section>
@endsection
