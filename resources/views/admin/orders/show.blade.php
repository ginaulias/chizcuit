@extends('admin.layout')

@section('admin-content')
@include('partials.order-card', ['order' => $order, 'admin' => true])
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
@if(!$order->isFinished())
<div class="oc">
    <h3 style="margin-top:0">Ubah Status</h3>
    <form method="POST" action="{{ route('admin.orders.status', $order) }}">
        @csrf @method('PATCH')
        <label for="status" style="margin-top:0">Status</label>
        <select class="f" id="status" name="status">
            @foreach(\App\Models\Order::STATUSES as $s)
            <option value="{{ $s }}" {{ $order->status === $s ? 'selected' : '' }}>{{ $s }}</option>
            @endforeach
        </select>
        @error('status')<p class="err-text">{{ $message }}</p>@enderror
        <button class="cta" type="submit" style="margin-top:10px">Ubah Status</button>
    </form>
    <h3>Batalkan Pesanan</h3>
    <form method="POST" action="{{ route('admin.orders.cancel', $order) }}">
        @csrf
        <label for="cancel_reason" style="margin-top:0">Alasan pembatalan (wajib)</label>
        <textarea class="f" id="cancel_reason" name="cancel_reason" rows="3" placeholder="Contoh: stok habis, alamat di luar jangkauan">{{ old('cancel_reason') }}</textarea>
        @error('cancel_reason')<p class="err-text">{{ $message }}</p>@enderror
        <button class="cta" type="submit" style="margin-top:10px">Konfirmasi pembatalan</button>
    </form>
</div>
@endif
<a href="{{ route('admin.orders.index') }}">← Kembali ke daftar pesanan</a>
@endsection
