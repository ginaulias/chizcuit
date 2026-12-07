<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('admin.menus.index', ['menus' => Menu::orderBy('category')->orderBy('name')->get()]);
    }

    public function create()
    {
        return view('admin.menus.form', ['menu' => new Menu()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.form', ['menu' => $menu]);
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->validated($request));

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /** Hapus menu. Order lama aman karena item menyimpan snapshot nama/harga. */
    public function destroy(Menu $menu)
    {
        $menu->delete();

        return back()->with('success', 'Menu dihapus.');
    }

    /** Toggle stok: Tersedia <-> Habis. */
    public function toggleStock(Menu $menu)
    {
        $menu->update(['is_available' => ! $menu->is_available]);

        return back()->with('success', $menu->name.' sekarang '.($menu->is_available ? 'Tersedia' : 'Habis').'.');
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'category' => ['required', 'in:ChizCuit,Bogel ChizCuit'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'price' => ['required', 'integer', 'min:1000'],
            'is_available' => ['sometimes', 'boolean'],
            'is_recommended' => ['sometimes', 'boolean'],
        ]);

        // Checkbox yang tidak dicentang tidak dikirim browser, jadi isi manual
        // dengan boolean() (false kalau tidak ada di request).
        $data['is_available'] = $request->boolean('is_available');
        $data['is_recommended'] = $request->boolean('is_recommended');

        return $data;
    }
}
