<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** Halaman sukses setelah checkout: tampilkan kode order CZ-xxxx. */
    public function success(Order $order)
    {
        // Pelanggan hanya boleh melihat pesanannya sendiri (admin boleh semua).
        if (auth()->id() !== $order->user_id && ! auth()->user()?->isAdmin() && $order->user_id !== null) {
            abort(403);
        }

        return view('orders.success', ['order' => $order->load('items')]);
    }

    /** Riwayat order: tab "Pesanan Saya" (aktif) dan "Riwayat" (Selesai/Dibatalkan). */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'now'); // now | history
        $query = Order::where('user_id', auth()->id())->latest();

        if ($tab === 'history') {
            $query->whereIn('status', ['Selesai', 'Dibatalkan']);
        } else {
            $query->whereNotIn('status', ['Selesai', 'Dibatalkan']);
        }

        return view('orders.index', [
            'orders' => $query->get(),
            'tab' => $tab,
            'activeCount' => Order::where('user_id', auth()->id())
                ->whereNotIn('status', ['Selesai', 'Dibatalkan'])->count(),
        ]);
    }

    /** Detail + lacak status (progress 4 langkah). */
    public function show(Order $order)
    {
        $this->authorizeOwner($order);

        return view('orders.show', ['order' => $order->load('items')]);
    }

    /** Batalkan pesanan — alasan wajib diisi. */
    public function cancel(Request $request, Order $order)
    {
        $this->authorizeOwner($order);

        if (! $order->canBeCancelled()) {
            return back()->with('error', 'Pesanan ini sudah tidak bisa dibatalkan.');
        }

        $data = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ]);

        $order->update(['status' => 'Dibatalkan', 'cancel_reason' => $data['cancel_reason']]);

        return redirect()->route('orders.index')->with('success', 'Pesanan '.$order->code.' dibatalkan.');
    }

    protected function authorizeOwner(Order $order): void
    {
        if (auth()->user()?->isAdmin()) {
            return;
        }
        if ($order->user_id !== null && $order->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
