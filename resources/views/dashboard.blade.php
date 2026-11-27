@extends('layout')

@section('title', 'Panel')

@section('content')
<div class="card server-card">
    <p class="muted">Hola, <strong>{{ $usuario->name }}</strong></p>

    <span class="label">Estás en el servidor</span>
    <span class="server-name">{{ $servidorActual }}</span>

    @if ($cambioServidor)
        <div class="alert warn">
            Iniciaste sesión en <strong>{{ $servidorLogin }}</strong>, pero ahora te atiende
            <strong>{{ $servidorActual }}</strong>. El balanceador te cambió de servidor y tu sesión se mantuvo.
        </div>
    @endif

    <dl class="details">
        <dt>IP del servidor</dt>    <dd>{{ $ipServidor }}</dd>
        <dt>Hostname</dt>           <dd>{{ $hostname }}</dd>
        <dt>Iniciaste sesión en</dt><dd>{{ $servidorLogin }}</dd>
        <dt>Hora de inicio</dt>     <dd>{{ $horaLogin }}</dd>
        <dt>Tu IP</dt>              <dd>{{ $ipCliente }}</dd>
    </dl>

    <div class="actions">
        <a class="btn secondary" href="{{ route('dashboard') }}">Recargar</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>
</div>
@endsection
