@extends('admin.layout')

@section('admin-content')
<div class="stats">
    <div class="st"><b>{{ $totalOrders }}</b><span>Total pesanan</span></div>
    <div class="st"><b>{{ $newOrders }}</b><span>Pesanan baru</span></div>
    <div class="st"><b>{{ $runningOrders }}</b><span>Sedang berjalan</span></div>
</div>
<h2>Pesanan terbaru</h2>
@if($latestOrders->isEmpty())
<p class="empty">Belum ada pesanan masuk.</p>
@else
    @foreach($latestOrders as $order)
    @include('partials.order-card', ['order' => $order, 'admin' => true])
    @endforeach
@endif
@endsection
