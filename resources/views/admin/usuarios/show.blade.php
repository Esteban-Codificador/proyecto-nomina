@extends('layouts.app')

@section('page-title', 'Detalle Usuario')

@section('content')
    <x-page-header :title="$item->name">
        <a href="{{ route('admin.usuarios.edit', $item) }}" class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
            Editar
        </a>
        <a href="{{ route('admin.usuarios.index') }}" class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
            Volver
        </a>
    </x-page-header>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        {{-- Datos del usuario --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Informacion</h3></div>
            <div class="px-6 py-4">
                <dl class="grid grid-cols-2 gap-4">
                    <div><dt class="text-xs text-gray-500">Nombre</dt><dd class="text-sm font-medium">{{ $item->name }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Email</dt><dd class="text-sm font-medium">{{ $item->email }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Documento</dt><dd class="text-sm font-medium">{{ $item->document_number ?? '-' }}</dd></div>
                    <div><dt class="text-xs text-gray-500">Estado</dt><dd><x-badge :color="$item->is_active ? 'green' : 'red'">{{ $item->is_active ? 'Activo' : 'Inactivo' }}</x-badge></dd></div>
                    <div><dt class="text-xs text-gray-500">Roles</dt><dd class="flex flex-wrap gap-1">@foreach($item->roles as $r)<x-badge color="indigo">{{ $r->name }}</x-badge>@endforeach</dd></div>
                    <div><dt class="text-xs text-gray-500">Ultimo acceso</dt><dd class="text-sm">{{ $item->last_login_at?->format('d/m/Y H:i') ?? 'Nunca' }}</dd></div>
                </dl>
            </div>
        </div>

        {{-- Historial de accesos --}}
        <div class="overflow-hidden rounded-lg bg-white shadow">
            <div class="border-b border-gray-200 px-6 py-4"><h3 class="text-base font-semibold text-gray-900">Historial de Accesos</h3></div>
            @if($item->loginHistory->isNotEmpty())
                <ul class="divide-y divide-gray-200">
                    @foreach($item->loginHistory as $log)
                        <li class="flex items-center justify-between px-6 py-2">
                            <div>
                                <x-badge :color="$log->action === 'login' ? 'green' : 'gray'">{{ $log->action }}</x-badge>
                                <span class="ml-2 text-xs text-gray-500">{{ $log->ip_address }}</span>
                            </div>
                            <span class="text-xs text-gray-400">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <div class="px-6 py-8 text-center text-sm text-gray-500">Sin registros de acceso.</div>
            @endif
        </div>
    </div>
@endsection
