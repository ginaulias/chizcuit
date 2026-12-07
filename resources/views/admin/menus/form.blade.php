@extends('admin.layout')

@section('admin-content')
<h2>{{ $menu->exists ? 'Edit Menu' : 'Tambah Menu' }}</h2>
<form method="POST" action="{{ $menu->exists ? route('admin.menus.update', $menu) : route('admin.menus.store') }}" enctype="multipart/form-data">
    @csrf
    @if($menu->exists) @method('PUT') @endif
    <div class="nf">
        <input class="f" type="text" name="name" value="{{ old('name', $menu->name) }}" placeholder="Nama menu" required>
        <select class="f" name="category">
            @foreach(['ChizCuit', 'Bogel ChizCuit'] as $cat)
            <option value="{{ $cat }}" {{ old('category', $menu->category ?? 'ChizCuit') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <input class="f" type="number" name="price" value="{{ old('price', $menu->price) }}" placeholder="Harga" min="1000" required>
    </div>
    @error('name')<p class="err-text">{{ $message }}</p>@enderror
    @error('price')<p class="err-text">{{ $message }}</p>@enderror
    <label for="description">Deskripsi</label>
    <textarea class="f" id="description" name="description" rows="3">{{ old('description', $menu->description) }}</textarea>
    <label for="image">Foto menu (JPG/PNG/WebP, maks 2 MB)</label>
    @if($menu->exists && $menu->imageUrl())
        <p><img src="{{ $menu->imageUrl() }}" alt="{{ $menu->name }}" style="width:120px;border-radius:12px"></p>
    @endif
    <input class="f" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    @if($menu->exists)<small style="color:var(--mut)">Kosongkan bila tidak ingin mengubah foto.</small>@endif
    @error('image')<p class="err-text">{{ $message }}</p>@enderror
    <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="is_available" value="1" {{ old('is_available', $menu->is_available ?? true) ? 'checked' : '' }}> Tersedia (stok ada)</label>
    <label style="display:flex;gap:8px;align-items:center"><input type="checkbox" name="is_recommended" value="1" {{ old('is_recommended', $menu->is_recommended ?? false) ? 'checked' : '' }}> Tampilkan di rekomendasi</label>
    <button class="cta" type="submit" style="max-width:240px;margin-top:12px">Simpan menu</button>
    <p style="margin-top:10px"><a href="{{ route('admin.menus.index') }}" style="color:#d4558a;font-weight:700">← Kembali ke daftar menu</a></p>
</form>
@endsection
