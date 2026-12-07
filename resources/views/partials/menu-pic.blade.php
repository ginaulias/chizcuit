{{-- Foto menu: <img> asli dari prototipe, atau kotak emoji kalau tidak ada foto. --}}
@if($menu->imageUrl())
<img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}" @isset($imgClass) class="{{ $imgClass }}" @endisset>
@else
<div class="pic b1" aria-hidden="true">🍰</div>
@endif
