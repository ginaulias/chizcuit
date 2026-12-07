<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    /** Tampilkan form checkout (ringkasan keranjang + data pemesan). */
    public function show()
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menus.index')->with('error', 'Keranjang masih kosong.');
        }

        return view('cart.index', [
            'items' => $this->cartItems($cart),
            'subtotal' => $this->subtotal($cart),
            'tax' => (int) round($this->subtotal($cart) * Order::TAX_RATE),
            'isOpen' => is_shop_open(),
            'mode' => session('mode', 'Pickup'),
            'checkout' => true,
            'timeSlot' => old('time_slot', session('time_slot', default_time_slot())),
        ]);
    }

    /** Simpan pesanan. Semua hitungan dilakukan di server. */
    public function store(Request $request)
    {
        $mode = session('mode', 'Pickup');

        $data = $request->validate([
            'customer_name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20'],
            'time_slot' => ['required', 'string', Rule::in(config('chizcuit.time_slots'))],
            'courier' => [Rule::requiredIf($mode === 'Delivery'), 'nullable', 'in:Grab,Gojek'],
            'address' => [Rule::requiredIf($mode === 'Delivery'), 'nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:QRIS,Transfer,Bayar di kasir'],
        ]);

        // Hari (delivery_day) tidak lagi dipilih pengguna — dihitung otomatis dari jam.
        $deliveryDay = slot_delivery_day($data['time_slot']);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('menus.index')->with('error', 'Keranjang masih kosong.');
        }

        // "Sekarang" hanya boleh saat toko buka; kalau tutup, wajib pre-order.
        if ($data['time_slot'] === 'Sekarang' && ! is_shop_open()) {
            return back()->withErrors(['time_slot' => 'Toko sedang tutup (buka pukul 10.00). Pilih rentang jam untuk pre-order.'])->withInput();
        }
        // Slot jam yang sudah lewat hari ini tidak boleh dipilih
        // (kecuali bila toko sudah tutup >= 18.00 — slot itu untuk besok).
        if ($data['time_slot'] !== 'Sekarang' && is_slot_passed($data['time_slot'])) {
            return back()->withErrors(['time_slot' => 'Rentang jam yang dipilih sudah lewat. Pilih rentang jam lain.'])->withInput();
        }

        // Ambil menu dari database (harga asli), lalu cek stok.
        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');
        foreach ($cart as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if (! $menu || ! $menu->is_available) {
                return back()->with('error', 'Ada menu yang sudah habis, silakan perbarui keranjang.');
            }
        }

        $subtotal = $this->subtotal($cart);
        $tax = (int) round($subtotal * Order::TAX_RATE);
        $fee = Order::deliveryFeeFor($mode, $data['courier'] ?? null);

        // Transaction: order + item-itemnya harus tersimpan semua, atau tidak sama sekali.
        $order = DB::transaction(function () use ($data, $deliveryDay, $mode, $cart, $menus, $subtotal, $tax, $fee) {
            $order = Order::create([
                'code' => $this->nextCode(),
                'user_id' => auth()->id(),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'type' => $mode,
                'time_slot' => $data['time_slot'],
                'delivery_day' => $deliveryDay,
                'courier' => $mode === 'Delivery' ? $data['courier'] : null,
                'address' => $mode === 'Delivery' ? $data['address'] : null,
                'payment_method' => $data['payment_method'],
                'status' => 'Baru',
                'subtotal' => $subtotal,
                'tax' => $tax,
                'delivery_fee' => $fee,
                'total' => $subtotal + $tax + $fee,
            ]);

            foreach ($cart as $menuId => $qty) {
                $menu = $menus->get($menuId);
                $order->items()->create([
                    'menu_id' => $menu->id,
                    'menu_name' => $menu->name, // snapshot nama + harga saat pesan
                    'price' => $menu->price,
                    'quantity' => $qty,
                ]);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('orders.success', $order)->with('success', 'Pesanan berhasil dibuat!');
    }

    /** Kode order berikutnya: setelah CZ-1002 jadi CZ-1003, dst. */
    protected function nextCode(): string
    {
        // Ambil angka terbesar dari kode yang sudah ada (CZ-0997 -> 997).
        $max = Order::pluck('code')
            ->map(fn ($code) => (int) preg_replace('/\D/', '', (string) $code))
            ->max();

        return 'CZ-'.(($max ?: 1000) + 1);
    }

    protected function cartItems(array $cart): array
    {
        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');
        $items = [];
        foreach ($cart as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if ($menu) {
                $items[] = ['menu' => $menu, 'qty' => $qty, 'line_total' => $menu->price * $qty];
            }
        }

        return $items;
    }

    protected function subtotal(array $cart): int
    {
        return collect($this->cartItems($cart))->sum('line_total');
    }
}
