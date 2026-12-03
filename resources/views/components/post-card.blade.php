@props(['post', 'featured' => false])
<article @class(['post-card', 'is-featured' => $featured]) data-reveal>
    <a href="{{ route('article', $post->slug) }}" class="post-image" tabindex="-1" aria-hidden="true">@if($image = \App\Support\SafeHtml::image($post->image))<img src="{{ $image }}" alt="" loading="lazy" width="640" height="420">@else<div class="post-placeholder"><x-pbi-icon name="book"/><span>BANK<br>INJIL.</span></div>@endif<span class="category">{{ $post->category }}</span></a>
    <div class="post-card-content">
        <div class="post-meta"><time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->translatedFormat('d F Y') }}</time><span>·</span><span>{{ $post->author }}</span></div>
        <h3><a href="{{ route('article', $post->slug) }}">{{ $post->title }}</a></h3>
        <p>{{ \Illuminate\Support\Str::limit($post->excerpt, $featured ? 220 : 130) }}</p>
        <a class="text-link" href="{{ route('article', $post->slug) }}">Baca renungan <span aria-hidden="true">↗</span></a>
    </div>
</article>
