@extends('layouts.app')

@section('title', 'Login')

@section('content')
<section class="card">
    <h2>Login</h2>

    {{-- ERROR HANDLING --}}
    @if ($errors->any())
        <div class="error" style="background:#b92323; padding:10px; color:white; border-radius:8px;">
            <ul style="margin:0; padding-left:1rem;">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" novalidate>
        @csrf

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required autocomplete="email">

        <label>Password</label>
        <input type="password" name="password" required autocomplete="current-password">

        <label style="display:flex; gap:.5rem; align-items:center; margin-top:.5rem;">
            <input type="checkbox" name="remember"> Remember me
        </label>

        <button type="submit">Masuk</button>
    </form>

    <p class="muted">
        Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
    </p>
</section>
@endsection
