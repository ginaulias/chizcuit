@extends('admin.layout')

@section('admin-content')
<h2>Tambah menu</h2>
<form method="POST" action="{{ route('admin.menus.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="nf">
        <input class="f" type="text" name="name" value="{{ old('name') }}" placeholder="Nama menu" required>
        <select class="f" name="category">
            @foreach(['ChizCuit', 'Bogel ChizCuit'] as $cat)
            <option value="{{ $cat }}" {{ old('category', 'ChizCuit') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <input class="f" type="number" name="price" value="{{ old('price') }}" placeholder="Harga" min="1000" required>
    </div>
    <label for="image">Foto menu (JPG/PNG/WebP, maks 2 MB)</label>
    <input class="f" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
    @error('image')<p class="err-text">{{ $message }}</p>@enderror
    @error('name')<p class="err-text">{{ $message }}</p>@enderror
    @error('price')<p class="err-text">{{ $message }}</p>@enderror
    <button class="cta" type="submit" style="max-width:240px">Simpan menu</button>
</form>
<h2>Daftar menu</h2>
@foreach($menus as $menu)
<div class="ar">
    <span class="nm">
        @if($menu->imageUrl())<img class="th" src="{{ $menu->imageUrl() }}" alt="">@else🍰 @endif{{ $menu->name }}<br>
        <small style="color:var(--mut)">{{ $menu->category }}</small>
    </span>
    <form method="POST" action="{{ route('admin.menus.update', $menu) }}">
        @csrf @method('PUT')
        <input type="hidden" name="name" value="{{ $menu->name }}">
        <input type="hidden" name="category" value="{{ $menu->category }}">
        <input type="hidden" name="description" value="{{ $menu->description }}">
        <input type="hidden" name="is_available" value="{{ $menu->is_available ? 1 : 0 }}">
        <input type="hidden" name="is_recommended" value="{{ $menu->is_recommended ? 1 : 0 }}">
        <input type="number" name="price" value="{{ $menu->price }}" min="1000" aria-label="Harga {{ $menu->name }}" onchange="this.form.submit()">
    </form>
    <form method="POST" action="{{ route('admin.menus.toggle-stock', $menu) }}">@csrf
        <button class="add" type="submit" style="{{ $menu->is_available ? '' : 'background:var(--mut)' }}">{{ $menu->is_available ? 'Tersedia' : 'Habis' }}</button>
    </form>
    <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Hapus menu {{ $menu->name }}?')">@csrf @method('DELETE')
        <button type="submit" aria-label="Hapus" style="font-size:18px">🗑️</button>
    </form>
</div>
@endforeach
<p style="margin-top:10px"><a href="{{ route('admin.menus.create') }}" style="color:#d4558a;font-weight:700">+ Tambah menu lengkap (dengan deskripsi &amp; rekomendasi)</a></p>
@endsection
