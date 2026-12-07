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

        // Upload foto ke disk yang dipakai (public secara default; s3 bila
        // FILESYSTEM_DISK=s3). Disimpan di storage/app/public/menu/ dengan
        // nama acak, kolom image berisi path relatif 'menu/xxxx.jpg'.
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('menu', config('filesystems.default'));
        }

        Menu::create($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.form', ['menu' => $menu]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            // Hapus file upload lama (foto prototipe tidak pernah dihapus).
            delete_uploaded_menu_image($menu->image);
            $data['image'] = $request->file('image')->store('menu', config('filesystems.default'));
        } else {
            // Tanpa file baru, foto lama harus tetap (jangan tertimpa null).
            unset($data['image']);
        }

        $menu->update($data);

        return redirect()->route('admin.menus.index')->with('success', 'Menu berhasil diperbarui.');
    }

    /** Hapus menu. Order lama aman karena item menyimpan snapshot nama/harga. */
    public function destroy(Menu $menu)
    {
        // Hapus juga file upload-nya (foto prototipe tidak pernah dihapus).
        delete_uploaded_menu_image($menu->image);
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
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // Checkbox yang tidak dicentang tidak dikirim browser, jadi isi manual
        // dengan boolean() (false kalau tidak ada di request).
        $data['is_available'] = $request->boolean('is_available');
        $data['is_recommended'] = $request->boolean('is_recommended');

        return $data;
    }
}
