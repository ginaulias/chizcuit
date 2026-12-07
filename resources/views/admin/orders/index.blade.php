@extends('admin.layout')

@section('admin-content')
@if($orders->isEmpty())
<p class="empty">Belum ada pesanan masuk.</p>
@else
    @foreach($orders as $order)
    @include('partials.order-card', ['order' => $order, 'admin' => true])
    @endforeach
@endif
@endsection
