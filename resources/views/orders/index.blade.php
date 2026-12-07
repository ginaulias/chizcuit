@extends('layouts.app')

@section('title', 'Order History — ChizCuit Order')

@section('content')
<header class="oh">
    <a href="{{ route('menus.index') }}" aria-label="Kembali">←</a>
    <b>Order History</b>
</header>
<main class="cw" style="padding-top:14px">
    <div class="nav">
        <a href="{{ route('orders.index', ['tab' => 'now']) }}" aria-pressed="{{ $tab !== 'history' ? 'true' : 'false' }}">Pesanan Saya{{ $activeCount ? ' (' . $activeCount . ')' : '' }}</a>
        <a href="{{ route('orders.index', ['tab' => 'history']) }}" aria-pressed="{{ $tab === 'history' ? 'true' : 'false' }}">Riwayat Order</a>
    </div>
    @if($orders->isEmpty())
    <p class="empty">{{ $tab === 'history' ? 'Belum ada riwayat order.' : 'Tidak ada pesanan yang sedang berjalan.' }}</p>
    @else
        @foreach($orders as $order)
        @include('partials.order-card', ['order' => $order, 'admin' => false])
        @endforeach
    @endif
</main>
@endsection
