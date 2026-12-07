{{-- Kontrol Tambah / +/- persis seperti prototipe (qctl). $cart = [menu_id => qty]. --}}
@php $qty = ($cart[$menu->id] ?? 0); @endphp
@if(!$menu->is_available)
<span class="sold">Stok habis</span>
@elseif($qty > 0)
<div class="qty">
    <form method="POST" action="{{ route('cart.update', $menu) }}">@csrf @method('PATCH')
        <input type="hidden" name="qty" value="{{ $qty - 1 }}">
        <button type="submit" aria-label="Kurangi">−</button>
    </form>
    <span>{{ $qty }}</span>
    <form method="POST" action="{{ route('cart.add', $menu) }}">@csrf
        <button type="submit" aria-label="Tambah">+</button>
    </form>
</div>
@else
<form method="POST" action="{{ route('cart.add', $menu) }}">@csrf
    <button class="tam" type="submit">Tambah</button>
</form>
@endif
