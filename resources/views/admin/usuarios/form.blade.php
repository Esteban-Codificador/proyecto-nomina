@extends('layouts.app')

@section('page-title', $item ? 'Editar Usuario' : 'Crear Usuario')

@section('content')
    <x-page-header :title="$item ? 'Editar Usuario' : 'Crear Usuario'" />

    <div class="mx-auto max-w-2xl">
        <x-form-card
            :action="$item ? route('admin.usuarios.update', $item) : route('admin.usuarios.store')"
            :method="$item ? 'PUT' : 'POST'"
        >
            <x-input label="Nombre" name="name" :value="$item?->name" required span="sm:col-span-3" />
            <x-input label="Email" name="email" type="email" :value="$item?->email" required span="sm:col-span-3" />
            <x-input label="Documento" name="document_number" :value="$item?->document_number" span="sm:col-span-3" />
            <x-checkbox label="Activo" name="is_active" :checked="$item?->is_active ?? true" span="sm:col-span-3" />
            <x-input label="Contrasena" name="password" type="password" span="sm:col-span-3"
                     :required="!$item" :hint="$item ? 'Dejar vacio para no cambiar' : ''" />
            <x-input label="Confirmar Contrasena" name="password_confirmation" type="password" span="sm:col-span-3"
                     :required="!$item" />

            {{-- Roles --}}
            <div class="sm:col-span-6">
                <label class="block text-sm font-medium text-gray-900 mb-2">
                    Roles <span class="text-red-500">*</span>
                </label>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-3">
                    @foreach($roles as $role)
                        <label class="flex items-center gap-2 rounded-md border border-gray-200 px-3 py-2 hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                   {{ in_array($role->id, old('roles', $item?->roles->pluck('id')->toArray() ?? [])) ? 'checked' : '' }}
                                   class="size-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600">
                            <span class="text-sm text-gray-700">{{ $role->name }}</span>
                        </label>
                    @endforeach
                </div>
                @error('roles')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
        </x-form-card>
    </div>
@endsection
