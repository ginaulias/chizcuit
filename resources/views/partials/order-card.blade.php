{{-- Kartu pesanan persis seperti orderCard() di prototipe. $admin = true untuk admin. --}}
@php
    $timeLabel = time_label($order->type, $order->time_slot);
    $courierLabel = $order->courier ? (config('chizcuit.courier_labels')[$order->courier] ?? $order->courier) : '';
@endphp
<div class="oc">
    <div class="hd"><b>{{ $order->code }} · {{ $order->customer_name }}</b><span class="badge b-{{ explode(' ', $order->status)[0] }}">{{ $order->status }}</span></div>
    <small>{{ $order->type }}{{ $order->type === 'Pickup' ? ' · ' . $timeLabel : ' · ' . $courierLabel . ' · ' . $timeLabel }} · {{ $order->payment_method }} · {{ $order->created_at->format('d/m/Y') }} {{ $order->created_at->format('H.i') }}</small>
    <small>{{ $order->items->map(fn($i) => $i->quantity . '× ' . $i->menu_name)->join(', ') }}</small>
    @if($order->type === 'Delivery' && $order->address)
    <small>📍 {{ $order->address }}</small>
    @endif
    @if(!empty($admin))
    <small>📞 {{ $order->phone }}</small>
    @endif
    <b style="display:block;margin-top:6px">{{ rupiah($order->total) }}</b>
    @if(empty($admin) && !in_array($order->status, ['Selesai', 'Dibatalkan'], true))
        @if($order->type === 'Delivery')
            @php
                $trkIndex = array_search($order->status, ['Baru', 'Diproses', 'Dikirim', 'Selesai'], true);
                $trkIndex = $trkIndex === false ? 0 : $trkIndex;
                $trkLabels = ['Pesanan diterima', 'Disiapkan', 'Dikirim', 'Sampai'];
                $trkMsgs = ['Menunggu konfirmasi dari toko.', 'Pesananmu sedang dibuat.', 'Kurir ' . $courierLabel . ' sedang menuju ' . $order->address . '.'];
            @endphp
            <ol class="trk" aria-label="Status pengiriman">
                @foreach($trkLabels as $k => $l)
                <li class="{{ $k < $trkIndex ? 'd' : ($k == $trkIndex ? 'c' : '') }}"><i></i>{{ $l }}</li>
                @endforeach
            </ol>
            <small>{{ $trkMsgs[$trkIndex] ?? '' }}</small>
        @else
            <small>{{ $order->status === 'Baru' ? 'Menunggu konfirmasi dari toko.' : ($order->status === 'Diproses' ? 'Pesananmu sedang dibuat.' : 'Siap diambil. Tunjukkan kode ' . $order->code . ' ke kasir.') }}</small>
        @endif
    @endif
    @if($order->cancel_reason)
    <small style="color:#c0392b">Alasan pembatalan: {{ $order->cancel_reason }}</small>
    @endif
    @if(!empty($admin) && $order->nextStatus())
    <div class="acts">
        <form method="POST" action="{{ route('admin.orders.status', $order) }}">@csrf @method('PATCH')
            <input type="hidden" name="status" value="{{ $order->nextStatus() }}">
            <button type="submit">Tandai {{ $order->nextStatus() }}</button>
        </form>
        @if(in_array($order->status, ['Baru', 'Diproses'], true))
        <a href="{{ route('admin.orders.show', $order) }}"><button type="button" class="g">Batalkan</button></a>
        @endif
    </div>
    @endif
    @if(empty($admin))
    <div class="acts"><a href="{{ route('orders.show', $order) }}"><button type="button" class="g">Lacak / Detail</button></a></div>
    @endif
</div>
