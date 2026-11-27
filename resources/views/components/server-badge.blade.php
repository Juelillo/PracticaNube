<div class="w-full bg-gray-900 text-gray-200 text-xs text-center py-2">
    Atendido por: <strong class="text-sky-400">{{ config('app.server_name') }}</strong>
    ({{ request()->server('SERVER_ADDR') ?? request()->server('LOCAL_ADDR') ?? 'IP desconocida' }})
</div>
