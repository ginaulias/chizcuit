<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /** Landing page: info outlet + pilih Pickup/Delivery. */
    public function home()
    {
        return view('home.index', [
            'recommended' => Menu::available()->recommended()->get(),
            'isOpen' => is_shop_open(),
            'closingSoon' => is_shop_closing_soon(),
        ]);
    }

    /** Daftar menu + pencarian + filter kategori. */
    public function index(Request $request)
    {
        $query = Menu::query();

        if ($request->filled('q')) {
            $query->where('name', 'like', '%'.$request->q.'%');
        }

        if ($request->filled('category') && $request->category !== 'Semua') {
            $query->where('category', $request->category);
        }

        $cart = session('cart', []);
        $menus = $query->orderBy('category')->orderBy('name')->get();
        return view('menus.index', [
            'menus' => $menus,
            'menusByCategory' => $menus->groupBy('category'),
            'recommended' => Menu::available()->recommended()->get(),
            'categories' => ['ChizCuit', 'Bogel ChizCuit'],
            'q' => $request->q,
            'category' => $request->category ?? 'Semua',
            'isOpen' => is_shop_open(),
            'closingSoon' => is_shop_closing_soon(),
            'cart' => $cart,
            'cartCount' => array_sum($cart),
            'cartSubtotal' => $menus->whereIn('id', array_keys($cart))->sum(fn ($m) => $m->price * ($cart[$m->id] ?? 0)),
            'mode' => session('mode'),
            'timeSlot' => session('time_slot', 'Sekarang'),
            'statusLabel' => shop_status_label(),
            'statusClass' => shop_status_class(),
        ]);
    }
}
