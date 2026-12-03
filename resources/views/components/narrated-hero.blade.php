@props(['narration' => null, 'visual' => null, 'brand' => null, 'world' => null, 'sections'])
@php
    $audioSource = \App\Support\SafeHtml::audio($narration?->audio_path) ?? asset('audio/bank-injil-intro.mp3');
    $transcript = $narration?->body ?? collect(preg_split('/\R\s*\R/', trim(file_get_contents(resource_path('audio/narration-id.txt')))))->map(fn($p) => '<p>'.e($p).'</p>')->implode('');
@endphp
<section class="narrated-hero gospel-world-hero program-exploration" id="perjalanan" data-narrated-hero data-state="idle" aria-label="Bumi diterangi Injil — pengantar Proyek BANK Injil">
    <div class="narrated-center">
        <p class="narrated-eyebrow">{{ $narration?->eyebrow ?? 'KLIK. DENGARKAN. TEMUKAN TERANG.' }}</p>
        <h1>@foreach(explode("\n", $visual?->title ?? "DARI GELAP.\nMENUJU TERANG.") as $line)<span>{{ $line }}</span>@endforeach</h1>
        <div class="narrated-copy"><p class="narrated-description">{{ $world?->description ?? 'Di tengah dunia yang gelap, Injil Kristus membawa terang. Mengenal Dia, menghidupi firman-Nya, dan meneruskan terang itu kepada sesama.' }}</p><div class="hero-live-caption" data-live-caption aria-hidden="true"></div></div>
        <button type="button" class="hero-listen" data-narration-start><span class="listen-symbol" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.3"><path d="m9 6 9 6-9 6Z"/></svg></span><span data-listen-label>{{ $narration?->button_label ?? 'Mulai mendengarkan' }}</span><span class="listen-wave" aria-hidden="true"><i></i><i></i><i></i><i></i></span></button>
        <span class="listen-note">Tekan tombol di atas untuk mendengarkan cerita.</span>
    </div>
    <div class="hero-world-stage" data-world-stage>
        <div class="particle-universe" aria-hidden="true"><div class="earth-fallback"></div><canvas id="world-canvas"></canvas></div>
        <button type="button" class="globe-drag-surface" data-globe-control hidden aria-label="Putar bumi dengan menyeret atau tombol panah. Tekan Home untuk mengembalikan posisi."></button>
        <svg class="gospel-illumination-beam" aria-hidden="true" focusable="false">
            <defs><linearGradient id="gospel-beam-gradient" gradientUnits="userSpaceOnUse"><stop stop-color="#fff2c7" stop-opacity=".8"/><stop offset=".4" stop-color="#f5ca76" stop-opacity=".24"/><stop offset="1" stop-color="#efc66e" stop-opacity="0"/></linearGradient></defs>
            <path data-light-fan fill="url(#gospel-beam-gradient)"/>
            <path data-light-rays fill="none" stroke="url(#gospel-beam-gradient)" stroke-width="1.5"/>
            <g class="gospel-light-particles" fill="#fff1bb">@for($particle = 0; $particle < 9; $particle++)<circle data-light-particle r="1.8" opacity="0"/>@endfor</g>
            <g fill="none" stroke="#f9d68a" stroke-width="1"><circle data-light-pulse opacity="0"/><circle data-light-pulse opacity="0"/></g>
        </svg>
        <div class="gospel-source" aria-hidden="true">
            <div class="gospel-book">
                <svg viewBox="0 0 140 120" focusable="false">
                    <defs><linearGradient id="gospel-pages"><stop stop-color="#fff9e5"/><stop offset="1" stop-color="#e6bc68"/></linearGradient></defs>
                    <path d="M8 31Q37 21 70 41Q103 21 132 31V100Q103 89 70 110Q37 89 8 100Z" fill="#a77b32" stroke="#e9be68" stroke-width="2"/>
                    <path d="M12 25Q40 19 70 38V103Q40 84 12 92Z" fill="url(#gospel-pages)"/>
                    <path d="M128 25Q100 19 70 38V103Q100 84 128 92Z" fill="url(#gospel-pages)"/>
                    <path d="M70 39V103" stroke="#fff8d9" stroke-width="2"/>
                    <g fill="none" stroke="#aa813e" stroke-width="1" opacity=".5"><path d="M24 40Q43 39 58 48M24 50Q43 49 58 58M24 60Q43 59 58 68M24 70Q43 69 58 78M82 48Q101 38 116 40M82 58Q101 48 116 50M82 68Q101 58 116 60M82 78Q101 68 116 70"/></g>
                </svg>
                <em class="gospel-light-origin"></em>
            </div>
            <span>{{ $world?->button_label ?? 'INJIL' }}</span>
        </div>
        <x-orbital-programs :sections="$sections" :visual="$visual" :minimal="true" />
        <p class="world-caption">{{ $world?->title ?? 'Terang Injil bagi dunia.' }}<span class="globe-instruction"><x-pbi-icon name="globe"/>Geser bumi untuk memutarnya</span></p>
    </div>
    <div class="hero-scanline" aria-hidden="true"></div>
    <div class="hero-coordinate coordinate-left"><span>{{ $brand?->title ?? 'PROYEK BANK INJIL' }}</span><span>INJIL. ROH. KERAJAAN.</span></div>
    <div class="hero-scroll-passage" aria-hidden="true"><p>{{ $visual?->description ?? 'Satu terang. Untuk setiap kehidupan.' }}</p><span>{{ $brand?->eyebrow ?? 'Injil. Roh. Kerajaan.' }}</span></div>
    <div class="hero-reel-progress" aria-hidden="true"><i></i></div>
    <div class="narrated-bottom"><span>{{ $brand?->eyebrow ?? 'INJIL. ROH. KERAJAAN.' }}</span><a href="#pelayanan">Jelajahi pelayanan <span aria-hidden="true">↓</span></a><button type="button" class="transcript-trigger" data-transcript-open>{{ $narration?->title ?? 'Dengarkan kisah kami' }} <span aria-hidden="true">+</span></button></div>
    <audio id="intro-narration" preload="none" src="{{ $audioSource }}" @if(!$narration?->audio_path) data-cues="{{ asset('audio/bank-injil-intro.json') }}" @endif></audio>
    <noscript><div class="noscript-narration"><p>Dengarkan pengantar Proyek BANK Injil.</p><audio controls preload="none" src="{{ $audioSource }}"></audio></div></noscript>
</section>
<aside class="narration-dock" data-narration-dock hidden aria-label="Pemutar narasi pengantar">
    <div class="narration-dock-head"><span class="dock-wave" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i></span><div><strong>{{ $narration?->title ?? 'Dengarkan kisah kami' }}</strong><span data-narration-status role="status" aria-live="polite">Siap didengarkan</span></div><button type="button" data-narration-stop aria-label="Hentikan dan tutup narasi">×</button></div>
    <label class="sr-only" for="narration-seek">Posisi narasi</label><input id="narration-seek" data-narration-seek type="range" min="0" max="1000" value="0" step="1" aria-valuetext="0 detik">
    <div class="narration-controls"><button type="button" class="narration-play" data-narration-toggle aria-label="Jeda narasi">Jeda</button><span class="narration-time" data-narration-time>0:00 / 0:00</span><label class="volume-label" for="narration-volume"><span>Volume</span><input id="narration-volume" data-narration-volume type="range" min="0" max="1" step=".05" value=".8"></label></div>
    <button class="dock-transcript" type="button" data-transcript-open>Baca transkrip narasi</button>
</aside>
<dialog class="narration-transcript" data-transcript-dialog data-lenis-prevent aria-labelledby="transcript-title"><div class="transcript-heading"><div><span class="eyebrow">PENGANTAR BANK INJIL</span><h2 id="transcript-title">{{ $narration?->title ?? 'Dengarkan kisah kami' }}</h2></div><button type="button" data-transcript-close aria-label="Tutup transkrip">×</button></div><div class="prose">{!! \App\Support\SafeHtml::display($transcript) !!}</div></dialog>
