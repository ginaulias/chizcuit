@extends('layouts.app')

@section('title', 'Masuk — ChizCuit Order')

@section('content')
<div class="login">
    <div class="hero"><img src="{{ asset('images/logo.jpg') }}" alt="ChizCuit"></div>
    <div class="lc">
        <h1>Selamat datang</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email</label>
            <input class="f" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="nama@email.com" required autofocus>
            @error('email')<p class="err-text">{{ $message }}</p>@enderror
            <label for="password">Kata sandi</label>
            <input class="f" type="password" id="password" name="password" autocomplete="current-password" placeholder="Kata sandi" required>
            @error('password')<p class="err-text">{{ $message }}</p>@enderror
            @if($errors->any() && !$errors->has('email') && !$errors->has('password'))
            <p role="alert" style="color:#c0392b;font-size:13px;margin-top:10px">{{ $errors->first() }}</p>
            @endif
            <button class="cta" type="submit" style="margin-top:8px">Masuk</button>
        </form>
        <p style="text-align:center;font-size:14px;color:var(--mut);margin-top:14px">Belum punya akun? <a href="{{ route('register') }}" style="color:#d4558a;font-weight:700">Daftar</a></p>
    </div>
</div>
@endsection
