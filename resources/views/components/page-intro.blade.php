@props(['title', 'eyebrow' => 'PROYEK BANK INJIL', 'description' => null, 'label' => null, 'art' => null, 'code' => 'INJIL.', 'number' => '01'])
<section class="page-hero inner-intro {{ $art ? 'has-artwork' : 'intro-editorial' }}">
    <div class="inner-intro-grid" aria-hidden="true"></div>
    <div class="container">
        <nav class="inner-breadcrumb" aria-label="Jejak halaman"><a href="{{ route('home') }}">Beranda</a><span aria-hidden="true">/</span><span>{{ $label ?? $title }}</span></nav>
        <div class="inner-intro-layout">
            <div class="inner-intro-copy">
                <span class="eyebrow intro-eyebrow"><i aria-hidden="true"></i>{{ $eyebrow }}</span>
                <h1>{{ $title }}</h1>
                @if($description)<p class="intro-description">{{ $description }}</p>@endif
                @if($slot->isNotEmpty())<div class="page-hero-actions">{{ $slot }}</div>@endif
            </div>
            @if($art)
                <div class="inner-artwork artwork-{{ $art }}" aria-hidden="true">
                    <div class="artwork-topline"><span>{{ $number }} / BANK INJIL</span><span>↗</span></div>
                    <div class="artwork-emblem"><x-motion-orbit :variant="in_array($art, ['kpbi', 'pipa', 'abim']) ? 'ink' : 'blue'" /></div>
                    <strong class="artwork-word">{{ $code }}</strong>
                    <div class="artwork-caption"><span>INJIL. ROH. KERAJAAN.</span><span>✦</span></div>
                </div>
            @endif
        </div>
        @isset($bottom)<div class="intro-bottom">{{ $bottom }}</div>@endisset
    </div>
</section>
