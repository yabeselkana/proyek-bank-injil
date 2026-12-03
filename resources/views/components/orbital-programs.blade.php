@props(['sections', 'visual', 'minimal' => false])
<div class="program-orbits" aria-hidden="true">@for($ring = 0; $ring < 5; $ring++)<i style="--ring:{{ $ring }}"></i>@endfor</div>
<div class="orbital-cards">
    @foreach(['kpbi' => 'book', 'pipa' => 'people', 'abim' => 'sun'] as $key => $icon)
    @php($program = $sections->get($key))
    <div class="orbit-item orbit-{{ $key }}" data-orbit-depth="{{ $loop->index + 1 }}"><a class="orbit-art art-{{ $key }}" href="{{ \App\Support\SafeHtml::url($program?->button_url, '/'.$key) }}" data-format-card data-tilt>
        <span class="art-meta">{{ $program?->eyebrow }}</span><strong>{{ $program?->title ?? strtoupper($key) }}</strong>
        <div class="art-kinetic" aria-hidden="true">@if($key === 'kpbi')<div class="kinetic-book">@for($leaf = 0; $leaf < 5; $leaf++)<i style="--leaf:{{ $leaf }}"></i>@endfor<x-pbi-icon name="sun"/></div>@elseif($key === 'pipa')<div class="kinetic-community">@for($person = 0; $person < 7; $person++)<i style="--person:{{ $person }}"></i>@endfor</div>@else<div class="kinetic-rays">@for($ray = 0; $ray < 12; $ray++)<i style="--ray:{{ $ray }}"></i>@endfor<span>?</span></div>@endif</div>
        <span class="art-foot">{{ $program?->description }}</span><span class="orbit-badge">{{ strtoupper($key) }} · <span data-format-label>4:5</span></span>
    </a></div>
    @endforeach
    @if(!$minimal)
    @if($image = \App\Support\SafeHtml::image($visual?->image))<div class="orbit-item orbit-photo" data-orbit-depth="1.5"><div class="orbit-art" data-format-card><img src="{{ $image }}" alt="Kebersamaan komunitas Proyek BANK Injil" width="240" height="300" loading="lazy"><span class="art-photo-caption">{{ $sections->get('brand')?->eyebrow }}</span></div></div>@endif
    <div class="orbit-item orbit-word" data-orbit-depth="2.5"><div class="orbit-art" data-format-card><span class="art-meta">{{ $sections->get('visual-marquee')?->description }}</span><span class="kinetic-word" aria-hidden="true">✦</span><strong>{{ $sections->get('visual-hero')?->description }}</strong></div></div>
    @endif
</div>
@if(!$minimal)
<x-light-sculpture class="orbit-sculpture sculpture-one"/>
<x-light-sculpture variant="blue" class="orbit-sculpture sculpture-two"/>
@endif
