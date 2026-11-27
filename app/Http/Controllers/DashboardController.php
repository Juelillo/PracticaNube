<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $servidorActual = config('app.server_name');
        $servidorLogin  = $request->session()->get('login_server', $servidorActual);

        return view('dashboard', [
            'usuario'        => $request->user(),
            'servidorActual' => $servidorActual,
            'servidorLogin'  => $servidorLogin,
            'cambioServidor' => $servidorLogin !== $servidorActual,
            'horaLogin'      => $request->session()->get('login_time', '-'),
            'ipServidor'     => $request->server('SERVER_ADDR') ?? $request->server('LOCAL_ADDR') ?? 'desconocida',
            'hostname'       => gethostname(),
            'ipCliente'      => $request->ip(),
        ]);
    }
}
