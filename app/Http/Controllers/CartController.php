<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

/**
 * Keranjang disimpan di session (bukan database) sampai checkout.
 * Format session 'cart': [menu_id => jumlah, ...]
 * Harga TIDAK pernah diambil dari form — selalu dibaca dari tabel menus.
 */
class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $menus = Menu::whereIn('id', array_keys($cart))->get()->keyBy('id');

        $items = [];
        $subtotal = 0;
        foreach ($cart as $menuId => $qty) {
            $menu = $menus->get($menuId);
            if (! $menu) {
                continue;
            }
            $items[] = ['menu' => $menu, 'qty' => $qty, 'line_total' => $menu->price * $qty];
            $subtotal += $menu->price * $qty;
        }

        return view('cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'tax' => (int) round($subtotal * config('chizcuit.tax_rate')),
            'isOpen' => is_shop_open(),
            'mode' => session('mode', 'Pickup'), // Pickup / Delivery, dipilih di landing
            'timeSlot' => session('time_slot', 'Sekarang'),
        ]);
    }

    /** Simpan pilihan Pickup/Delivery dari landing page. */
    public function setMode(Request $request)
    {
        $request->validate(['mode' => ['required', 'in:Pickup,Delivery']]);
        session(['mode' => $request->mode]);

        return redirect()->route('menus.index');
    }

    /** Simpan pilihan jam Pickup/Delivery dari popup di halaman menu. Hanya jam — hari dihitung otomatis di server. */
    public function setTime(Request $request)
    {
        $request->validate([
            'time_slot' => ['required', 'string', \Illuminate\Validation\Rule::in(config('chizcuit.time_slots'))],
        ]);

        $slot = $request->time_slot;

        // "Sekarang" hanya boleh saat toko buka; slot yang sudah lewat ditolak
        // (kecuali bila toko sudah tutup >= 18.00 — slot itu untuk besok).
        if ($slot === 'Sekarang' && ! is_shop_open()) {
            return back()->withErrors(['time_slot' => 'Toko sedang tutup (buka pukul 10.00). Pilih rentang jam.'])->withInput();
        }
        if ($slot !== 'Sekarang' && is_slot_passed($slot)) {
            return back()->withErrors(['time_slot' => 'Rentang jam yang dipilih sudah lewat. Pilih rentang jam lain.'])->withInput();
        }

        session(['time_slot' => $slot, 'delivery_day' => slot_delivery_day($slot)]);

        return redirect()->route('menus.index');
    }

    public function add(Request $request, Menu $menu)
    {
        if (! $menu->is_available) {
            return back()->with('error', $menu->name.' sedang habis.');
        }

        $cart = session('cart', []);
        $cart[$menu->id] = ($cart[$menu->id] ?? 0) + 1;
        session(['cart' => $cart]);

        return back()->with('success', $menu->name.' ditambahkan ke keranjang.');
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate(['qty' => ['required', 'integer', 'min:0', 'max:99']]);

        $cart = session('cart', []);
        if ($request->qty === 0) {
            unset($cart[$menu->id]);
        } else {
            $cart[$menu->id] = $request->qty;
        }
        session(['cart' => $cart]);

        return back();
    }

    public function remove(Menu $menu)
    {
        $cart = session('cart', []);
        unset($cart[$menu->id]);
        session(['cart' => $cart]);

        return back();
    }

    public function clear()
    {
        session()->forget('cart');

        return back();
    }
}
