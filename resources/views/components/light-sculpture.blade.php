@props(['variant' => 'gold'])
<div {{ $attributes->class(['light-sculpture', 'sculpture-'.$variant]) }} aria-hidden="true"><div class="sculpture-spin">@for($petal = 0; $petal < 8; $petal++)<i style="--petal:{{ $petal }}"></i>@endfor<span></span></div></div>
