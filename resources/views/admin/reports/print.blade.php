@php
    $monthNames = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $monthLabel = $monthNames[(int) substr($month, 5, 2) - 1] . ' ' . substr($month, 0, 4);
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan ChizCuit - {{ $monthLabel }}</title>
</head>
<body style="font-family:Arial,sans-serif;color:#222">
    <h2>Laporan Keuangan ChizCuit</h2>
    <p>Periode: {{ $monthLabel }}<br>Pesanan selesai: {{ $orders->count() }} &middot; Penjualan: {{ rupiah($orders->sum('subtotal')) }} &middot; Pajak 10%: {{ rupiah($orders->sum('tax')) }} &middot; Ongkir: {{ rupiah($orders->sum('delivery_fee')) }} &middot; <b>Total pendapatan: {{ rupiah($revenue) }}</b></p>
    <table border="1" cellspacing="0" cellpadding="6" style="border-collapse:collapse;width:100%;font-size:12px">
        <thead><tr><th>Tanggal</th><th>ID</th><th>Pelanggan</th><th>Tipe</th><th>Bayar</th><th>Subtotal</th><th>Pajak</th><th>Ongkir</th><th>Total</th></tr></thead>
        <tbody>
            @foreach($orders as $o)
            <tr><td>{{ $o->created_at->format('d/m/Y') }}</td><td>{{ $o->code }}</td><td>{{ $o->customer_name }}</td><td>{{ $o->typeLabel() }}</td><td>{{ $o->payment_method }}</td><td style="text-align:right">{{ rupiah($o->subtotal) }}</td><td style="text-align:right">{{ rupiah($o->tax) }}</td><td style="text-align:right">{{ rupiah($o->delivery_fee) }}</td><td style="text-align:right">{{ rupiah($o->total) }}</td></tr>
            @endforeach
        </tbody>
        <tfoot><tr><td colspan="5"><b>Total {{ $monthLabel }}</b></td><td style="text-align:right"><b>{{ rupiah($orders->sum('subtotal')) }}</b></td><td style="text-align:right"><b>{{ rupiah($orders->sum('tax')) }}</b></td><td style="text-align:right"><b>{{ rupiah($orders->sum('delivery_fee')) }}</b></td><td style="text-align:right"><b>{{ rupiah($revenue) }}</b></td></tr></tfoot>
    </table>
    <p style="margin-top:14px;font-size:12px;color:#666">Gunakan dialog cetak browser dan pilih "Simpan sebagai PDF" untuk menyimpan laporan ini sebagai PDF.</p>
    <script>window.onload = function () { window.print(); };</script>
</body>
</html>
