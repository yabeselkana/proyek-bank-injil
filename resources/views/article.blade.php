@extends('layouts.site')
@section('title', $post->title)
@section('description', $post->excerpt ?: $post->title)
@section('content')
@php($readMinutes = max(1, (int) ceil(str_word_count(strip_tags($post->body ?? '')) / 200)))
<x-page-intro :title="$post->title" :eyebrow="$post->category ?: 'KABAR & RENUNGAN'" label="Kabar & Renungan">
    <div class="article-byline"><span class="author-avatar" aria-hidden="true">{{ mb_substr($post->author ?? 'B', 0, 1) }}</span><div><strong>{{ $post->author }}</strong><span><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time><i aria-hidden="true">·</i>{{ $readMinutes }} menit baca</span></div></div>
</x-page-intro>
<section class="inner-content-section article-reading">
    <div class="container">
        @if($image = \App\Support\SafeHtml::image($post->image))<img class="article-cover modern-cover" src="{{ $image }}" alt="{{ $post->title }}" width="1200" height="600">@endif
        <div class="document-layout">
            <aside class="document-sidebar"><a class="back-to-journal" href="{{ route('blog') }}">← Kembali ke jurnal</a><span class="eyebrow">DALAM TULISAN INI</span><nav data-content-nav aria-label="Isi tulisan"><a href="#tulisan">Mulai membaca</a></nav><span class="reading-note">{{ $readMinutes }} menit untuk merenung.</span></aside>
            <article id="tulisan" class="prose modern-document article-document" data-content-outline>{!! \App\Support\SafeHtml::display($post->body) !!}<a href="{{ route('blog') }}" class="button outline-button article-back">← Kembali ke semua tulisan</a></article>
        </div>
    </div>
</section>
@if($related->isNotEmpty())
<section class="section related-journal"><div class="container"><div class="collection-heading"><div><span class="eyebrow">LANJUTKAN RENUNGANMU</span><h2>Benih untuk bertumbuh.</h2></div><a href="{{ route('blog') }}" class="text-link">Semua tulisan ↗</a></div><div class="post-grid two">@foreach($related as $post)<x-post-card :post="$post"/>@endforeach</div></div></section>
@endif
@endsection
