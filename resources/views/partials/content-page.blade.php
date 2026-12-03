<div class="content-story story-page-{{ $page->slug }}" data-story-page>
    <section class="page-hero inner-intro story-intro">
        <div class="container">
            <nav class="inner-breadcrumb" aria-label="Jejak halaman"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span><span>{{ $page->title }}</span></nav>
            <div class="story-intro-layout">
                <div class="story-intro-copy">{!! \App\Support\ContentIcons::replace($presentation['hero']) !!}</div>
                @if($photo = \App\Support\SafeHtml::image($section?->image ?? $sections->get('visual-hero')?->image))
                    <figure class="story-photograph">
                        <div class="story-photo-frame"><img src="{{ $photo }}" alt="Kegiatan Proyek BANK Injil" width="800" height="650" fetchpriority="high"></div>
                        <figcaption><span>Dokumentasi pelayanan</span><span>Proyek BANK Injil</span></figcaption>
                    </figure>
                @endif
            </div>
            @if($page->slug === 'kpbi')
                <a class="story-participant-link" href="{{ route('login') }}"><x-pbi-icon name="user"/> Sudah terdaftar? <strong>Masuk ruang peserta <span aria-hidden="true">↗</span></strong></a>
            @endif
        </div>
    </section>
    @if($presentation['navigation'])
    <div class="story-navigation">
        <nav class="container" aria-label="Bagian {{ $page->title }}">
            @foreach($presentation['navigation'] as $item)
                <a href="#{{ $item['id'] }}">{{ $item['label'] }}</a>
            @endforeach
        </nav>
    </div>
    @endif
    <article class="story-content" id="isi">{!! \App\Support\ContentIcons::replace($presentation['body']) !!}</article>
</div>
