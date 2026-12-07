@extends('layouts.app')

@section('title', 'ChizCuit Order')

@section('content')
<div class="land">
    <img class="lg" src="{{ asset('images/logo.jpg') }}" alt="ChizCuit">
    <button class="sc outletBtn" type="button" onclick="document.getElementById('outletPop').classList.add('on')" aria-label="Lihat alamat dan jam buka ChizCuit">
        <img src="{{ asset('images/logo.jpg') }}" alt="">
        <div style="flex:1;text-align:left"><b>ChizCuit</b><br><span data-shop-status class="{{ $isOpen ? ($closingSoon ? 'soon' : 'open') : 'shut' }}">● {{ shop_status_label() }}</span></div>
        <span aria-hidden="true">›</span>
    </button>
    <div class="closed" data-closed-banner @if($isOpen) style="display:none" @endif>Toko sedang tutup (buka pukul 10.00-18.00). Kamu tetap bisa <b>pre-order</b>: pesan sekarang dan pilih rentang jam pengambilan untuk besok.</div>
    <h4>Cara menggunakan ChizCuit Order</h4>
    <div class="steps">
        <div><span class="ic">👆</span>Pesan</div>
        <span>→</span>
        <div><span class="ic">📱</span>Bayar</div>
        <span>→</span>
        <div><span class="ic">🍰</span>Makan</div>
    </div>
    <h4>Pilih cara nikmati cheesecuit-mu</h4>
    <form method="POST" action="{{ route('cart.mode') }}">@csrf
        <button class="big" type="submit" name="mode" value="Pickup">Ambil di Outlet</button>
    </form>
    <form method="POST" action="{{ route('cart.mode') }}">@csrf
        <button class="big" type="submit" name="mode" value="Delivery">Pesan Antar</button>
    </form>
    <p style="font-size:14px;color:var(--mut);margin-top:8px">Hai, {{ auth()->user()->name }} · <a href="{{ route('orders.index') }}" style="color:#d4558a;font-weight:700">Order History</a></p>
</div>

<div class="ov" id="outletPop">
    <div class="bs" role="dialog" aria-modal="true" aria-label="Outlet Info">
        <div class="hd2"><h3>Outlet Info</h3><button class="x" type="button" onclick="document.getElementById('outletPop').classList.remove('on')" aria-label="Tutup">×</button></div>
        <div style="text-align:left">
            <b style="font-size:20px">ChizCuit Pamulang</b>
            <p style="color:var(--mut);font-weight:500;margin:10px 0 2px;line-height:1.55">📍 Jl. Melati Raya No. 18, Pamulang Barat, Kec. Pamulang,<br>Kota Tangerang Selatan, Banten 15417, Indonesia</p>
            <h4 style="margin:18px 0 4px;font-size:17px">Jam Operasional</h4>
            @php $todayIdx = (\Carbon\Carbon::now('Asia/Jakarta')->dayOfWeek + 6) % 7; @endphp
            @foreach(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'] as $i => $day)
            <div class="orow{{ $i == $todayIdx ? ' today' : '' }}"><span>{{ strtoupper($day) }}</span><span>10:00 - 18:00</span></div>
            @endforeach
        </div>
    </div>
</div>
@endsection
