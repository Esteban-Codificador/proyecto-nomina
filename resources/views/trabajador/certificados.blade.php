@extends('layouts.trabajador')

@section('page-title', 'Certificados')

@section('content')
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <div class="overflow-hidden rounded-lg bg-white p-6 shadow">
            <h3 class="text-base font-semibold text-gray-900">Certificado Laboral</h3>
            <p class="mt-2 text-sm text-gray-500">Solicita un certificado de tu vinculación laboral actual.</p>
            <button type="button" class="mt-4 rounded-md bg-teal-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-500">
                Solicitar Certificado
            </button>
        </div>

        <div class="overflow-hidden rounded-lg bg-white p-6 shadow">
            <h3 class="text-base font-semibold text-gray-900">Certificado de Ingresos y Retención</h3>
            <p class="mt-2 text-sm text-gray-500">Descarga tu certificado de ingresos y retención por año.</p>
            <button type="button" class="mt-4 rounded-md bg-teal-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-teal-500">
                Solicitar Certificado
            </button>
        </div>
    </div>
@endsection
