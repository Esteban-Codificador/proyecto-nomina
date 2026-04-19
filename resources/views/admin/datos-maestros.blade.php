@extends('layouts.app')

@section('page-title', 'Datos Maestros')

@section('content')
    <x-page-header title="Datos Maestros" description="Catalogos y configuraciones base del sistema." />

    <div class="space-y-8">
        @foreach($catalogos as $grupo => $items)
            <div>
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wider text-gray-500">{{ $grupo }}</h3>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($items as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center gap-3 rounded-lg bg-white px-4 py-3 shadow-sm ring-1 ring-gray-200 hover:ring-indigo-300 hover:shadow transition-all">
                            <div class="flex size-8 items-center justify-center rounded-md bg-indigo-50 text-indigo-600">
                                <svg class="size-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                                </svg>
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ $item['label'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection
