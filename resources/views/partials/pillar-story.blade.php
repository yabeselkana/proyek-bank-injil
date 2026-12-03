@php($pillars = $sections->get('pillars'))
<section class="pillars-section pillar-story" id="pelayanan" aria-labelledby="pillars-heading">
    <div class="container">
        <div class="pillar-story-intro">
            <h2 id="pillars-heading">{{ $pillars?->title }}</h2>
            <p>{{ $pillars?->description }}</p>
        </div>
        <div class="pillar-stage" data-pillar-stage>
            <div class="pillar-scenes">
                @foreach(['kpbi' => 'book', 'pipa' => 'people', 'abim' => 'sun'] as $key => $icon)
                    @php($pillar = $sections->get($key))
                    @php($image = \App\Support\SafeHtml::image($pillar?->image))
                    <article class="pillar-scene pillar-scene-{{ $key }}" id="pilar-{{ $key }}" aria-labelledby="pilar-title-{{ $key }}" data-pillar-scene>
                        <figure class="pillar-image">
                            @if($image)
                                <img src="{{ $image }}" alt="Dokumentasi pelayanan {{ $pillar?->title }}" width="960" height="720" loading="lazy">
                            @else
                                <x-pbi-icon :name="$icon" class="pillar-image-symbol"/>
                            @endif
                            <figcaption><x-pbi-icon :name="$icon"/>{{ $pillar?->eyebrow }}</figcaption>
                        </figure>
                        <div class="pillar-scene-copy">
                            <h3 id="pilar-title-{{ $key }}">{{ $pillar?->title }}</h3>
                            <p class="pillar-full-name">{{ $pillar?->description }}</p>
                            <div class="pillar-description">{!! \App\Support\SafeHtml::display($pillar?->body) !!}</div>
                            <a href="{{ \App\Support\SafeHtml::url($pillar?->button_url) }}" class="pillar-visit">
                                {{ $pillar?->button_label }}
                                <x-pbi-icon name="arrow-right"/>
                            </a>
                        </div>
                    </article>
                @endforeach
                <div class="pillar-light-sweep" aria-hidden="true"></div>
            </div>
            <div class="pillar-stage-footer">
                <nav class="pillar-chapters" aria-label="Tiga pilar pelayanan">
                    @foreach(['kpbi', 'pipa', 'abim'] as $key)
                        <a href="#pilar-{{ $key }}" data-pillar-jump="{{ $loop->index }}">
                            <span class="pillar-chapter-index" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $sections->get($key)?->title }}</span>
                            <span class="pillar-chapter-track" aria-hidden="true"><i></i></span>
                        </a>
                    @endforeach
                </nav>
                <p class="pillar-scroll-note"><span>Scroll untuk menjelajahi</span><x-pbi-icon name="arrow-right"/></p>
            </div>
        </div>
    </div>
</section>
