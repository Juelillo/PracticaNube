@extends('layout')

@section('title', 'Crear cuenta')

@section('content')
<div class="card">
    <h1>Crear cuenta</h1>

    @if ($errors->any())
        <div class="alert error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label>Nombre
            <input type="text" name="name" value="{{ old('name') }}" required autofocus>
        </label>
        <label>Correo
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>Contraseña
            <input type="password" name="password" minlength="8" required>
        </label>
        <label>Confirmar contraseña
            <input type="password" name="password_confirmation" minlength="8" required>
        </label>
        <button type="submit">Registrarme</button>
    </form>

    <p class="muted">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
</div>
@endsection
