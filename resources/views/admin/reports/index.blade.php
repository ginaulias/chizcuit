@extends('admin.layout')

@section('admin-content')
@php
    $monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $monthLabel = $monthNames[(int) substr($month, 5, 2) - 1] . ' ' . substr($month, 0, 4);
@endphp
<h2>Laporan Keuangan Bulanan</h2>
<div class="rp">
    <form method="GET" action="{{ route('admin.reports.index') }}">
        <label for="month" style="margin-top:0">Pilih bulan</label>
        <select class="f" id="month" name="month" style="max-width:240px" onchange="this.form.submit()">
            @foreach($months as $m)
            <option value="{{ $m }}" {{ $month === $m ? 'selected' : '' }}>{{ $monthNames[(int) substr($m, 5, 2) - 1] }} {{ substr($m, 0, 4) }}</option>
            @endforeach
        </select>
    </form>
    <div class="stats">
        <div class="st"><b>{{ $count }}</b><span>Pesanan selesai</span></div>
        <div class="st"><b>{{ rupiah($sales) }}</b><span>Penjualan</span></div>
        <div class="st"><b>{{ rupiah($tax) }}</b><span>Pajak 10%</span></div>
        <div class="st"><b>{{ rupiah($deliveryFee) }}</b><span>Ongkir</span></div>
        <div class="st"><b>{{ rupiah($revenue) }}</b><span>Total pendapatan</span></div>
    </div>
    <div class="wx">
        @if($orders->isEmpty())
        <p class="empty" style="padding:20px 0">Tidak ada pesanan selesai pada bulan ini.</p>
        @else
        <table class="tbl">
            <thead><tr><th>Tanggal</th><th>ID</th><th>Pelanggan</th><th>Tipe</th><th>Bayar</th><th class="n">Subtotal</th><th class="n">Pajak</th><th class="n">Ongkir</th><th class="n">Total</th></tr></thead>
            <tbody>
                @foreach($orders as $o)
                <tr><td>{{ $o->created_at->format('d/m/Y') }}</td><td>{{ $o->code }}</td><td>{{ $o->customer_name }}</td><td>{{ $o->typeLabel() }}</td><td>{{ $o->payment_method }}</td><td class="n">{{ rupiah($o->subtotal) }}</td><td class="n">{{ rupiah($o->tax) }}</td><td class="n">{{ rupiah($o->delivery_fee) }}</td><td class="n">{{ rupiah($o->total) }}</td></tr>
                @endforeach
            </tbody>
            <tfoot><tr><td colspan="5">Total {{ $monthLabel }}</td><td class="n">{{ rupiah($sales) }}</td><td class="n">{{ rupiah($tax) }}</td><td class="n">{{ rupiah($deliveryFee) }}</td><td class="n">{{ rupiah($revenue) }}</td></tr></tfoot>
        </table>
        @endif
    </div>
    @if($recent->count())
    <p style="font-size:13px;color:var(--mut);margin:4px 0 8px">Sekilas {{ $recent->count() }} transaksi terakhir bulan ini:</p>
    @foreach($recent as $o)
    <div class="ci">
        <div>{{ $o->code }} · {{ $o->customer_name }}<br><small>{{ $o->created_at->format('d/m/Y') }} {{ $o->created_at->format('H.i') }} · {{ $o->typeLabel() }} · {{ $o->payment_method }}</small></div>
        <b>{{ rupiah($o->total) }}</b>
    </div>
    @endforeach
    @endif
    <a class="opt" href="{{ route('admin.reports.print', ['month' => $month]) }}" target="_blank" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin:10px 0;font-weight:700" @if(!$orders->count()) aria-disabled="true" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin:10px 0;font-weight:700;opacity:.4" @endif>📄 Cetak Laporan (PDF)</a>
    <a class="opt" href="{{ route('admin.reports.csv', ['month' => $month]) }}" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin-bottom:10px;font-weight:700" @if(!$orders->count()) aria-disabled="true" style="display:flex;justify-content:center;align-items:center;gap:10px;width:100%;padding:15px;border:1.5px solid var(--line);border-radius:14px;margin-bottom:10px;font-weight:700;opacity:.4" @endif>📊 Cetak Laporan (Excel)</a>
</div>
@endsection
