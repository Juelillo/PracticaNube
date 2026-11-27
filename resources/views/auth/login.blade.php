@extends('layout')

@section('title', 'Iniciar sesión')

@section('content')
<div class="card">
    <h1>Iniciar sesión</h1>

    @if ($errors->any())
        <div class="alert error">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label>Correo
            <input type="email" name="email" value="{{ old('email') }}" required autofocus>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <label class="check">
            <input type="checkbox" name="remember"> Recordarme
        </label>
        <button type="submit">Entrar</button>
    </form>

    <p class="muted">¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate</a></p>
</div>
@endsection
