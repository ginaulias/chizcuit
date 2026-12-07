@extends('layouts.app')

@section('title', 'Keranjang — ChizCuit Order')

@section('content')
@php
    $modeLabel = $mode === 'Delivery' ? 'Pesan Antar' : 'Ambil di Outlet';
    $isCheckout = !empty($checkout);
    $courier = old('courier', 'Grab');
    $fee = $mode === 'Delivery' ? (config('chizcuit.delivery_fees')[$courier] ?? 0) : 0;
    $payOptions = $mode === 'Delivery' ? ['QRIS', 'Transfer'] : ['QRIS', 'Transfer', 'Bayar di kasir'];
@endphp
<div class="ov on">
    <div class="sheet" role="dialog" aria-modal="true" aria-label="Keranjang">
        <div class="sh"><h3>{{ $isCheckout ? 'Checkout · ' . $modeLabel : 'Keranjang · ' . $modeLabel }}</h3><a class="x" href="{{ route('menus.index') }}" aria-label="Tutup">×</a></div>
        @if(empty($items))
        <div class="sb"><p class="empty">Keranjang masih kosong.</p></div>
        <div class="sf"><a class="cta" href="{{ route('menus.index') }}" style="display:block;text-align:center">Lihat Menu</a></div>
        @elseif(!$isCheckout)
        <div class="sb">
            @foreach($items as $item)
            <div class="ci">
                <div>{{ $item['menu']->name }}<br><small>{{ rupiah($item['menu']->price) }}</small></div>
                <div class="qty">
                    <form method="POST" action="{{ route('cart.update', $item['menu']) }}">@csrf @method('PATCH')
                        <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                        <button type="submit" aria-label="Kurangi">−</button>
                    </form>
                    <span>{{ $item['qty'] }}</span>
                    <form method="POST" action="{{ route('cart.add', $item['menu']) }}">@csrf
                        <button type="submit" aria-label="Tambah">+</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        <div class="sf">
            <div class="sum t"><span>Subtotal</span><span>{{ rupiah($subtotal) }}</span></div>
            <a class="cta" href="{{ route('checkout.show') }}" style="display:block;text-align:center">Lanjut checkout</a>
        </div>
        @else
        <form method="POST" action="{{ route('checkout.store') }}" style="display:flex;flex-direction:column;flex:1;min-height:0">
            @csrf
            <div class="sb">
                @if($errors->any())
                <p role="alert" style="color:#c0392b;font-size:13px;margin-top:6px">{{ $errors->first() }}</p>
                @endif
                @foreach($items as $item)
                <div class="ci">
                    <div>{{ $item['menu']->name }}<br><small>{{ rupiah($item['menu']->price) }}</small></div>
                    <span>{{ $item['qty'] }}×</span>
                </div>
                @endforeach
                <label for="customer_name">Nama</label>
                <input class="f" type="text" id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name ?? '') }}" required>
                @error('customer_name')<p class="err-text">{{ $message }}</p>@enderror
                <label for="phone">No. WhatsApp</label>
                <input class="f" type="tel" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone ?? '') }}" inputmode="tel" placeholder="08xxxxxxxxxx" required>
                @error('phone')<p class="err-text">{{ $message }}</p>@enderror
                <div class="demo" style="margin-top:12px;background:var(--yell);border-radius:12px;padding:10px 14px;font-size:13px">
                    {{ $mode === 'Delivery' ? '🛵 Pesan Antar' : '🛍️ Ambil di Outlet' }} · {{ time_label($mode, old('time_slot', $timeSlot ?? 'Sekarang')) }}
                    <a href="{{ route('menus.index') }}" style="color:#d4558a;font-weight:700">Ubah jam</a>
                </div>
                <input type="hidden" name="time_slot" value="{{ old('time_slot', $timeSlot ?? 'Sekarang') }}">
                @error('time_slot')<p class="err-text">{{ $message }}</p>@enderror
                @if($mode === 'Delivery')
                <label>Kurir pengantaran</label>
                <div class="cr">
                    @foreach(['Grab' => 'GrabExpress', 'Gojek' => 'GoSend'] as $c => $label)
                    <label>
                        <input type="radio" name="courier" value="{{ $c }}" {{ $courier === $c ? 'checked' : '' }}>
                        {{ $label }}<br><small>{{ rupiah(config('chizcuit.delivery_fees')[$c]) }}</small>
                    </label>
                    @endforeach
                </div>
                @error('courier')<p class="err-text">{{ $message }}</p>@enderror
                <label for="address">Alamat pengantaran</label>
                <textarea class="f" id="address" name="address" rows="3" placeholder="Jalan, nomor rumah, patokan">{{ old('address') }}</textarea>
                @error('address')<p class="err-text">{{ $message }}</p>@enderror
                @endif
                <label for="note">Catatan (opsional)</label>
                <input class="f" type="text" id="note" name="note" value="{{ old('note') }}">
                <label>Pembayaran</label>
                <div class="pay">
                    @foreach($payOptions as $pay)
                    <label>
                        <input type="radio" name="payment_method" value="{{ $pay }}" {{ old('payment_method', 'QRIS') === $pay ? 'checked' : '' }}>
                        {{ $pay }}
                    </label>
                    @endforeach
                </div>
                @error('payment_method')<p class="err-text">{{ $message }}</p>@enderror
            </div>
            <div class="sf">
                <div class="sum"><span>Subtotal</span><span>{{ rupiah($subtotal) }}</span></div>
                <div class="sum"><span>Pajak 10%</span><span>{{ rupiah($tax) }}</span></div>
                @if($fee)
                <div class="sum"><span>Ongkir {{ config('chizcuit.courier_labels')[$courier] ?? $courier }}</span><span>{{ rupiah($fee) }}</span></div>
                @endif
                <div class="sum t"><span>Total</span><span>{{ rupiah($subtotal + $tax + $fee) }}</span></div>
                <button class="cta" type="submit">Buat pesanan</button>
            </div>
        </form>
        @endif
    </div>
</div>
@endsection
