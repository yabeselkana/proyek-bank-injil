@php($photos = $product->photoUrls())
@if(count($photos))
    <div class="product-gallery" data-product-gallery data-gallery-title="{{ $product->title }}" aria-label="Galeri foto {{ $product->title }}">
        <figure class="product-gallery-stage" data-gallery-stage @if(count($photos) > 1) tabindex="0" @endif aria-label="{{ count($photos) > 1 ? 'Foto produk. Gunakan tombol panah untuk mengganti foto.' : 'Foto '.$product->title }}">
            <img data-gallery-main src="{{ $photos[0] }}" alt="{{ $product->title }} — foto 1 dari {{ count($photos) }}" width="900" height="900" draggable="false" decoding="async">
        </figure>
        @if(count($photos) > 1)
            <div class="product-gallery-controls">
                <button type="button" data-gallery-prev aria-label="Foto sebelumnya"><x-pbi-icon name="chevron-left"/></button>
                <span data-gallery-count aria-live="polite" aria-atomic="true">Foto 1 dari {{ count($photos) }}</span>
                <button type="button" data-gallery-next aria-label="Foto berikutnya"><x-pbi-icon name="chevron-right"/></button>
            </div>
            <div class="product-gallery-thumbs" role="group" aria-label="Pilih foto produk">
                @foreach($photos as $photo)
                    <button type="button" data-gallery-index="{{ $loop->index }}" data-gallery-src="{{ $photo }}" aria-label="Lihat foto {{ $loop->iteration }} — {{ $product->title }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">
                        <img src="{{ $photo }}" alt="" width="96" height="96" loading="lazy" decoding="async">
                    </button>
                @endforeach
            </div>
            <noscript><div class="product-gallery-noscript">@foreach(array_slice($photos, 1) as $photo)<img src="{{ $photo }}" alt="{{ $product->title }} — foto {{ $loop->iteration + 1 }}" width="900" height="900" loading="lazy">@endforeach</div></noscript>
        @endif
    </div>
@else
    <x-product-art :product="$product"/>
@endif
