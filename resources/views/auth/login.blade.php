@extends('layouts.guest')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label for="email" class="mb-1 block text-[12px] font-medium text-[#6B7280]">Correo electronico</label>
            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                   class="block w-full rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[7px] text-[13px] text-gray-900 focus:border-[#0E55B9] focus:ring-1 focus:ring-[#0E55B9] focus:outline-none">
            @error('email')<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-[12px] font-medium text-[#6B7280]">Contrasena</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required
                   class="block w-full rounded-[6px] border border-[#E5E7EB] bg-white px-2.5 py-[7px] text-[13px] text-gray-900 focus:border-[#0E55B9] focus:ring-1 focus:ring-[#0E55B9] focus:outline-none">
            @error('password')<p class="mt-0.5 text-[11px] text-red-500">{{ $message }}</p>@enderror
        </div>
        <div class="flex items-center">
            <input id="remember" name="remember" type="checkbox" class="size-3.5 rounded border-gray-300 text-[#0E55B9] focus:ring-[#0E55B9]">
            <label for="remember" class="ml-2 text-[12px] text-gray-600">Recordarme</label>
        </div>
        <button type="submit" class="flex w-full justify-center rounded-[6px] bg-[#0E55B9] px-3 py-[8px] text-[13px] font-semibold text-white hover:bg-[#0A3F8A]">
            Iniciar Sesion
        </button>
    </form>
@endsection
