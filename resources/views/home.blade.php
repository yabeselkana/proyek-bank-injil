@extends('layouts.site')
@section('content')
@php($visual = $sections->get('visual-hero'))
<x-narrated-hero :narration="$sections->get('hero-narration')" :visual="$visual" :brand="$sections->get('brand')" :world="$sections->get('hero-world')" :sections="$sections" />
@php($verse = $sections->get('verse'))
<section class="verse-strip"><div class="container"><span class="verse-spark">✦</span><p>“{{ $verse?->title }}”</p><span class="eyebrow">{{ $verse?->eyebrow }}</span></div></section>
@php($about = $sections->get('about'))
<section class="section about-section" id="tentang"><x-motion-orbit variant="blue" /><div class="container"><span class="eyebrow">{{ $about?->eyebrow }}</span><h2 class="manifesto-heading" data-word-reveal>{{ $about?->title }}</h2><div class="about-afterword"><div class="community-peek" data-reveal><img data-parallax src="{{ \App\Support\SafeHtml::image($visual?->image ?? $about?->image) }}" alt="Bertumbuh dalam persekutuan" width="600" height="420" loading="lazy"><span><x-pbi-icon name="people"/> Rumah untuk bertumbuh bersama.</span></div><div class="about-copy" data-reveal><p>{{ $about?->description }}</p><div class="small-prose">{!! \App\Support\SafeHtml::display($about?->body) !!}</div><a class="button outline-button" href="{{ \App\Support\SafeHtml::url($about?->button_url) }}">{{ $about?->button_label }}</a></div></div></div></section>
@php($marquee = $sections->get('visual-marquee'))
<div class="marquee-band"><div class="marquee-track"><span>{{ $marquee?->title ?? 'BELAJAR. BERTUMBUH. BERCAHAYA.' }} <b>✦</b></span><span aria-hidden="true">{{ $marquee?->title ?? 'BELAJAR. BERTUMBUH. BERCAHAYA.' }} <b>✦</b></span><span aria-hidden="true">{{ $marquee?->title ?? 'BELAJAR. BERTUMBUH. BERCAHAYA.' }} <b>✦</b></span></div></div>
@include('partials.pillar-story')
@php($gathering = $sections->get('gathering'))
<section class="section gathering-section"><div class="container gathering-grid"><div data-reveal><span class="eyebrow">{{ $gathering?->eyebrow }}</span><h2>{{ $gathering?->title }}</h2><p>{{ $gathering?->description }}</p><a class="text-link" href="/jadwal">{{ $gathering?->button_label }}<span class="link-line"></span></a></div><div class="events-list">@forelse($events as $event)<x-event-card :event="$event"/>@empty<p>Jadwal pertemuan akan segera diumumkan.</p>@endforelse</div></div></section>
@php($testimony = $sections->get('testimonials'))
@if($testimonials->isNotEmpty())
<section class="section testimony-section"><div class="container"><div class="section-heading centered" data-reveal><span class="eyebrow">{{ $testimony?->eyebrow }}</span><h2>{{ $testimony?->title }}</h2></div><div class="testimony-grid">@foreach($testimonials as $testimony)<figure data-reveal><span class="quote-mark">“</span><blockquote>{{ $testimony->quote }}</blockquote><figcaption><span class="avatar">{{ mb_substr($testimony->name, 0, 1) }}</span><span><strong>{{ $testimony->name }}</strong><small>{{ $testimony->role }}</small></span></figcaption></figure>@endforeach</div></div></section>
@endif
@php($journal = $sections->get('journal'))
@include('partials.home-merchandise')
<section class="section journal-section"><div class="container"><div class="section-heading split-heading" data-reveal><div><span class="eyebrow">{{ $journal?->eyebrow }}</span><h2>{{ $journal?->title }}</h2></div><a class="text-link" href="/blog">{{ $journal?->button_label }}<span class="link-line"></span></a></div><div class="post-grid">@forelse($posts as $post)<x-post-card :post="$post"/>@empty<p>Renungan baru akan segera hadir.</p>@endforelse</div></div></section>
@php($support = $sections->get('support'))
<section class="support-banner"><x-motion-orbit variant="ink" /><div class="container" data-reveal><span class="eyebrow">{{ $support?->eyebrow }}</span><h2>{{ $support?->title }}</h2><p>{{ $support?->description }}</p><a class="button gold-button" href="{{ \App\Support\SafeHtml::url($support?->button_url) }}">{{ $support?->button_label }}<x-pbi-icon name="sun"/></a></div></section>
@endsection
