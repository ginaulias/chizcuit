@extends('layouts.app')

@section('title', 'Lacak Pesanan ' . $order->code . ' — ChizCuit Order')

@section('content')
<header class="oh">
    <a href="{{ route('orders.index') }}" aria-label="Kembali">←</a>
    <b>Detail Pesanan</b>
</header>
<main class="cw" style="padding-top:14px">
    @include('partials.order-card', ['order' => $order, 'admin' => false])
    <div class="oc">
        <h3 style="margin-top:0">Rincian</h3>
        @foreach($order->items as $item)
        <div class="ci">
            <div>{{ $item->menu_name }}<br><small>{{ rupiah($item->price) }} × {{ $item->quantity }}</small></div>
            <b>{{ rupiah($item->lineTotal()) }}</b>
        </div>
        @endforeach
        <div class="sum"><span>Subtotal</span><span>{{ rupiah($order->subtotal) }}</span></div>
        <div class="sum"><span>Pajak 10%</span><span>{{ rupiah($order->tax) }}</span></div>
        @if($order->delivery_fee)
        <div class="sum"><span>Ongkir</span><span>{{ rupiah($order->delivery_fee) }}</span></div>
        @endif
        <div class="sum t"><span>Total</span><span>{{ rupiah($order->total) }}</span></div>
    </div>
    @if($order->canBeCancelled())
    <div class="oc">
        <h3 style="margin-top:0">Batalkan {{ $order->code }}</h3>
        <form method="POST" action="{{ route('orders.cancel', $order) }}">
            @csrf
            <label for="cancel_reason" style="margin-top:0">Alasan pembatalan (wajib)</label>
            <textarea class="f" id="cancel_reason" name="cancel_reason" rows="3" placeholder="Contoh: berubah pikiran">{{ old('cancel_reason') }}</textarea>
            @error('cancel_reason')<p class="err-text">{{ $message }}</p>@enderror
            <button class="cta" type="submit" style="margin-top:10px">Konfirmasi pembatalan</button>
        </form>
    </div>
    @endif
</main>
@endsection
