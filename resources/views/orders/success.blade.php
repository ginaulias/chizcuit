@extends('layouts.app')

@section('title', 'Pesanan Diterima — ChizCuit Order')

@section('content')
<main class="cw">
    <div class="ok">
        <div class="e">🎉</div>
        <h3>Terima kasih!</h3>
        <p>Pesananmu sedang kami siapkan.</p>
        <div class="code">{{ $order->code }}</div>
        <p>{{ $order->typeLabel() }} · {{ rupiah($order->total) }} · {{ $order->payment_method }}</p>
    </div>
    <a class="cta" href="{{ route('orders.index') }}" style="display:block;text-align:center">Lihat order history</a>
    <p style="text-align:center;margin-top:12px"><a href="{{ route('orders.show', $order) }}" style="color:#d4558a;font-weight:700">Lacak Pesanan</a></p>
</main>
@endsection
