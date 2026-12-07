@extends('layouts.app')

@section('title', 'Daftar — ChizCuit Order')

@section('content')
<div class="login">
    <div class="hero"><img src="{{ asset('images/logo.jpg') }}" alt="ChizCuit"></div>
    <div class="lc">
        <h1>Daftar akun</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label for="name">Nama</label>
            <input class="f" type="text" id="name" name="name" value="{{ old('name') }}" autocomplete="name" placeholder="Nama kamu" required autofocus>
            @error('name')<p class="err-text">{{ $message }}</p>@enderror
            <label for="email">Email</label>
            <input class="f" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="nama@email.com" required>
            @error('email')<p class="err-text">{{ $message }}</p>@enderror
            <label for="phone">No. WhatsApp</label>
            <input class="f" type="tel" id="phone" name="phone" value="{{ old('phone') }}" inputmode="tel" autocomplete="tel" placeholder="08xxxxxxxxxx" required>
            @error('phone')<p class="err-text">{{ $message }}</p>@enderror
            <label for="password">Kata sandi</label>
            <input class="f" type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required>
            @error('password')<p class="err-text">{{ $message }}</p>@enderror
            <label for="password_confirmation">Konfirmasi kata sandi</label>
            <input class="f" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Ulangi kata sandi" required>
            <button class="cta" type="submit" style="margin-top:8px">Daftar</button>
        </form>
        <p style="text-align:center;font-size:14px;color:var(--mut);margin-top:14px">Sudah punya akun? <a href="{{ route('login') }}" style="color:#d4558a;font-weight:700">Masuk</a></p>
    </div>
</div>
@endsection
