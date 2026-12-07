<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** Daftar semua pesanan, terbaru dulu; bisa filter status. */
    public function index(Request $request)
    {
        $query = Order::with('items')->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        return view('admin.orders.index', [
            'orders' => $query->get(),
            'statuses' => Order::STATUSES,
            'filter' => $request->status,
        ]);
    }

    public function show(Order $order)
    {
        return view('admin.orders.show', ['order' => $order->load('items')]);
    }

    /** Ubah status pesanan (mengikuti alur Baru -> ... -> Selesai). */
    public function updateStatus(Request $request, Order $order)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(Order::STATUSES)],
        ]);

        if ($order->isFinished()) {
            return back()->with('error', 'Pesanan yang sudah Selesai/Dibatalkan tidak bisa diubah.');
        }

        $order->update(['status' => $data['status']]);

        return back()->with('success', 'Status '.$order->code.' diubah menjadi '.$data['status'].'.');
    }

    /** Batalkan pesanan — alasan wajib diisi. */
    public function cancel(Request $request, Order $order)
    {
        $data = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:500'],
        ]);

        if ($order->isFinished()) {
            return back()->with('error', 'Pesanan ini sudah selesai/dibatalkan.');
        }

        $order->update(['status' => 'Dibatalkan', 'cancel_reason' => $data['cancel_reason']]);

        return back()->with('success', 'Pesanan '.$order->code.' dibatalkan.');
    }
}
