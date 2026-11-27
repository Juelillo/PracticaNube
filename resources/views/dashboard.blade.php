@php
    $servidorActual = config('app.server_name');
    $servidorLogin  = session('login_server', $servidorActual);
    $cambioServidor = $servidorLogin !== $servidorActual;
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-gray-900">
                <h3 class="text-2xl font-bold">Hola, {{ auth()->user()->name }} 👋</h3>
                <p class="text-gray-500 text-sm">{{ auth()->user()->email }}</p>

                <div class="mt-6 rounded-xl bg-gradient-to-br from-blue-600 to-sky-500 text-white text-center p-6">
                    <span class="block text-sm opacity-90">Estás conectado al servidor</span>
                    <span class="block text-4xl font-extrabold mt-1 break-all">{{ $servidorActual }}</span>
                </div>

                @if ($cambioServidor)
                    <div class="mt-4 rounded-lg bg-amber-100 text-amber-800 text-sm p-4">
                        Iniciaste sesión en <strong>{{ $servidorLogin }}</strong>, pero ahora te está atendiendo
                        <strong>{{ $servidorActual }}</strong>. El balanceador te cambió de servidor y tu sesión se mantuvo.
                    </div>
                @endif

                <table class="w-full text-sm mt-6">
                    <tbody class="divide-y divide-gray-200">
                        <tr><th class="text-left text-gray-500 py-2 w-1/2">Servidor actual</th><td>{{ $servidorActual }}</td></tr>
                        <tr><th class="text-left text-gray-500 py-2">Hostname</th><td>{{ gethostname() }}</td></tr>
                        <tr><th class="text-left text-gray-500 py-2">IP del servidor</th><td>{{ request()->server('SERVER_ADDR') ?? request()->server('LOCAL_ADDR') ?? 'desconocida' }}</td></tr>
                        <tr><th class="text-left text-gray-500 py-2">Servidor donde iniciaste sesión</th><td>{{ $servidorLogin }}</td></tr>
                        <tr><th class="text-left text-gray-500 py-2">Hora de inicio de sesión</th><td>{{ session('login_time', '-') }}</td></tr>
                        <tr><th class="text-left text-gray-500 py-2">Tu IP</th><td>{{ request()->ip() }}</td></tr>
                    </tbody>
                </table>

                <a href="{{ route('dashboard') }}" class="inline-block mt-6 px-4 py-2 bg-gray-800 text-white text-sm rounded-md hover:bg-gray-700">
                    Recargar
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
